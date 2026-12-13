use crate::{json, kv};
use std::collections::HashMap;
use std::fs::{self, File};
use std::io::{Read, Seek, SeekFrom};
use std::path::Path;

/// Parse a multi-line Hestia `KEY='VALUE'` conf file into a key-value map.
pub fn parse_conf_file(path: &Path) -> HashMap<String, String> {
    let mut map = HashMap::new();
    let Ok(content) = fs::read_to_string(path) else {
        return map;
    };
    for raw_line in content.lines() {
        let line = raw_line.trim();
        if line.is_empty() || line.starts_with('#') {
            continue;
        }
        for (k, v) in kv::parse_record(line) {
            map.insert(k, v);
        }
    }
    map
}

/// Normalize a GitHub repo URL or `owner/repo` string to lowercase `owner/repo`.
pub fn normalize_github_repo(raw: &str) -> String {
    let mut s = raw.trim().to_ascii_lowercase();
    for prefix in [
        "https://github.com/",
        "http://github.com/",
        "git@github.com:",
        "ssh://git@github.com/",
    ] {
        if let Some(rest) = s.strip_prefix(prefix) {
            s = rest.to_string();
            break;
        }
    }
    if let Some(rest) = s.strip_suffix(".git") {
        s = rest.to_string();
    }
    s.trim_matches('/').to_string()
}

/// Subcommand: `github-app-status-json <data_dir>`
pub fn cmd_github_app_status_json(args: &[String]) -> i32 {
    if args.is_empty() {
        eprintln!("Usage: hestia-core github-app-status-json <data_dir>");
        return 2;
    }
    let data_dir = Path::new(&args[0]);
    let conf_path = data_dir.join("github").join("app.conf");
    let pem_path = data_dir.join("github").join("private-key.pem");

    if !conf_path.is_file() {
        println!("{{\"configured\":\"no\"}}");
        return 0;
    }

    let rec = parse_conf_file(&conf_path);
    let get = |k: &str| rec.get(k).map(String::as_str).unwrap_or("");
    let has_pem = fs::metadata(&pem_path)
        .map(|m| m.is_file() && m.len() > 0)
        .unwrap_or(false);

    let mut out = String::from("{");
    json::str_field(&mut out, "configured", "yes", false);
    json::str_field(&mut out, "APP_ID", get("APP_ID"), true);
    json::str_field(&mut out, "APP_SLUG", get("APP_SLUG"), true);
    json::str_field(&mut out, "CLIENT_ID", get("CLIENT_ID"), true);
    json::str_field(&mut out, "HAS_PEM", if has_pem { "yes" } else { "no" }, true);
    json::str_field(&mut out, "DATE", get("DATE"), true);
    out.push('}');
    println!("{out}");
    0
}

/// Subcommand: `github-user-status-json <data_dir> <user>`
pub fn cmd_github_user_status_json(args: &[String]) -> i32 {
    if args.len() < 2 {
        eprintln!("Usage: hestia-core github-user-status-json <data_dir> <user>");
        return 2;
    }
    let data_dir = Path::new(&args[0]);
    let user = &args[1];

    let user_dir = data_dir.join("users").join(user);
    let user_app_conf = user_dir.join("github").join("app.conf");
    let user_app_pem = user_dir.join("github").join("private-key.pem");
    let sys_app_conf = data_dir.join("github").join("app.conf");
    let sys_app_pem = data_dir.join("github").join("private-key.pem");

    let mut app_configured = "no";
    let mut app_scope = "none";
    let mut app_slug = String::new();

    if user_app_conf.is_file() && user_app_pem.is_file() {
        app_configured = "yes";
        app_scope = "user";
        let app_rec = parse_conf_file(&user_app_conf);
        app_slug = app_rec.get("APP_SLUG").cloned().unwrap_or_default();
    } else if sys_app_conf.is_file() && sys_app_pem.is_file() {
        app_configured = "yes";
        app_scope = "system";
        let app_rec = parse_conf_file(&sys_app_conf);
        app_slug = app_rec.get("APP_SLUG").cloned().unwrap_or_default();
    }

    let mut connected = "no";
    let mut inst_id = String::new();
    let mut acc_login = String::new();
    let mut acc_type = String::new();
    let mut conn_date = String::new();

    let user_gh_conf = user_dir.join("github.conf");
    if user_gh_conf.is_file() {
        let gh_rec = parse_conf_file(&user_gh_conf);
        if let Some(id) = gh_rec.get("INSTALLATION_ID") {
            if !id.is_empty() {
                connected = "yes";
                inst_id = id.clone();
                acc_login = gh_rec.get("ACCOUNT_LOGIN").cloned().unwrap_or_default();
                acc_type = gh_rec.get("ACCOUNT_TYPE").cloned().unwrap_or_default();
                conn_date = gh_rec.get("DATE").cloned().unwrap_or_default();
            }
        }
    }

    let mut out = String::from("{");
    json::str_field(&mut out, "APP_CONFIGURED", app_configured, false);
    json::str_field(&mut out, "APP_SCOPE", app_scope, true);
    json::str_field(&mut out, "APP_SLUG", &app_slug, true);
    json::str_field(&mut out, "CONNECTED", connected, true);
    json::str_field(&mut out, "INSTALLATION_ID", &inst_id, true);
    json::str_field(&mut out, "ACCOUNT_LOGIN", &acc_login, true);
    json::str_field(&mut out, "ACCOUNT_TYPE", &acc_type, true);
    json::str_field(&mut out, "DATE", &conn_date, true);
    out.push('}');
    println!("{out}");
    0
}

/// Subcommand: `git-domain-map-json <user_git_conf>`
/// Maps normalized `owner/repo` -> array of domains linked in `git.conf`.
pub fn cmd_git_domain_map_json(args: &[String]) -> i32 {
    if args.is_empty() {
        eprintln!("Usage: hestia-core git-domain-map-json <user_git_conf>");
        return 2;
    }
    let content = fs::read_to_string(&args[0]).unwrap_or_default();
    let mut map: HashMap<String, Vec<String>> = HashMap::new();

    for raw_line in content.lines() {
        let line = raw_line.trim();
        if line.is_empty() {
            continue;
        }
        let rec = kv::parse_record(line);
        let domain = rec.get("DOMAIN").map(String::as_str).unwrap_or("");
        let repo = rec.get("REPO").map(String::as_str).unwrap_or("");
        if domain.is_empty() || repo.is_empty() {
            continue;
        }
        let norm = normalize_github_repo(repo);
        if norm.contains('/') {
            let entry = map.entry(norm).or_default();
            if !entry.iter().any(|d| d == domain) {
                entry.push(domain.to_string());
            }
        }
    }

    let mut keys: Vec<&String> = map.keys().collect();
    keys.sort();

    let mut out = String::from("{");
    for (idx, k) in keys.iter().enumerate() {
        if idx > 0 {
            out.push(',');
        }
        out.push('"');
        out.push_str(&json::escape(k));
        out.push_str("\":[");
        if let Some(domains) = map.get(*k) {
            for (d_idx, d) in domains.iter().enumerate() {
                if d_idx > 0 {
                    out.push(',');
                }
                out.push('"');
                out.push_str(&json::escape(d));
                out.push('"');
            }
        }
        out.push(']');
    }
    out.push('}');
    println!("{out}");
    0
}

/// Safe log tail helper reused by `git-logs-json`.
pub fn read_log_tail_string(filepath: &Path, expected_dir: Option<&Path>, max_lines: usize, max_bytes: u64) -> String {
    if let Some(parent) = filepath.parent() {
        if fs::symlink_metadata(parent).map(|m| m.file_type().is_symlink()).unwrap_or(false) {
            return String::new();
        }
    }
    let meta = match fs::symlink_metadata(filepath) {
        Ok(m) if !m.file_type().is_symlink() && m.is_file() => m,
        _ => return String::new(),
    };

    if let Some(dir) = expected_dir {
        let Ok(real_dir) = fs::canonicalize(dir) else {
            return String::new();
        };
        let Ok(real_file) = fs::canonicalize(filepath) else {
            return String::new();
        };
        if !real_file.starts_with(&real_dir) {
            return String::new();
        }
    }

    let size = meta.len();
    if size == 0 {
        return String::new();
    }

    let Ok(mut f) = File::open(filepath) else {
        return String::new();
    };
    let offset = size.saturating_sub(max_bytes);
    if offset > 0 && f.seek(SeekFrom::Start(offset)).is_err() {
        return String::new();
    }

    let mut buf = Vec::with_capacity((size - offset) as usize);
    if f.read_to_end(&mut buf).is_err() {
        return String::new();
    }

    let text = String::from_utf8_lossy(&buf).replace("\r\n", "\n");
    let mut lines: Vec<&str> = text.split('\n').collect();
    if offset > 0 && lines.len() > 1 {
        lines.remove(0);
    }
    if lines.len() > max_lines {
        let start = lines.len() - max_lines;
        lines = lines[start..].to_vec();
    }

    let mut out = String::new();
    if offset > 0 {
        out.push_str(&format!("... (showing last {max_lines} lines)\n"));
    }
    out.push_str(&lines.join("\n"));
    out
}

/// Subcommand: `git-logs-json <git_conf> <domain> <log_dir> [--lines N] [--max-bytes B]`
/// Reads deploy status + commit metadata + build/webhook log tails in one call.
pub fn cmd_git_logs_json(args: &[String]) -> i32 {
    if args.len() < 3 {
        eprintln!("Usage: hestia-core git-logs-json <git_conf> <domain> <log_dir> [--lines N] [--max-bytes B]");
        return 2;
    }
    let git_conf = &args[0];
    let domain = &args[1];
    let log_dir = Path::new(&args[2]);
    let mut max_lines: usize = 120;
    let mut max_bytes: u64 = 65536;

    let mut i = 3;
    while i < args.len() {
        match args[i].as_str() {
            "--lines" if i + 1 < args.len() => {
                max_lines = args[i + 1].parse().unwrap_or(120);
                i += 2;
            }
            "--max-bytes" if i + 1 < args.len() => {
                max_bytes = args[i + 1].parse().unwrap_or(65536);
                i += 2;
            }
            _ => i += 1,
        }
    }

    let conf_content = fs::read_to_string(git_conf).unwrap_or_default();
    let needle = format!("DOMAIN='{domain}'");
    let rec = conf_content
        .lines()
        .find(|l| l.contains(&needle))
        .map(kv::parse_record)
        .unwrap_or_default();
    let get = |k: &str| rec.get(k).map(String::as_str).unwrap_or("");

    let deploy_status = {
        let s = get("LAST_DEPLOY_STATUS");
        if s.is_empty() { "success" } else { s }
    };
    let deploy_duration = {
        let d = get("LAST_DEPLOY_DURATION");
        if d.is_empty() { "0" } else { d }
    };
    let last_commit_date = format!("{} {}", get("DATE"), get("TIME")).trim().to_string();

    let build_log = read_log_tail_string(&log_dir.join("git_build.log"), Some(log_dir), max_lines, max_bytes);
    let github_log = read_log_tail_string(&log_dir.join("git_webhook.log"), Some(log_dir), max_lines, max_bytes);

    let mut out = String::from("{");
    json::str_field(&mut out, "status", "ok", false);
    json::str_field(&mut out, "build_log", &build_log, true);
    json::str_field(&mut out, "github_log", &github_log, true);
    json::str_field(&mut out, "deploy_status", deploy_status, true);
    json::str_field(&mut out, "deploy_duration", deploy_duration, true);
    json::str_field(&mut out, "last_commit", get("LAST_COMMIT"), true);
    json::str_field(&mut out, "last_commit_msg", get("LAST_COMMIT_MSG"), true);
    json::str_field(&mut out, "last_commit_author", get("LAST_COMMIT_AUTHOR"), true);
    json::str_field(&mut out, "last_commit_date", &last_commit_date, true);
    out.push('}');
    println!("{out}");
    0
}

// =========================================================================
// Pure-Rust SHA-256 & HMAC-SHA256 (zero external crates)
// =========================================================================

const SHA256_K: [u32; 64] = [
    0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5,
    0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174,
    0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da,
    0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967,
    0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85,
    0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070,
    0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3,
    0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2,
];

fn sha256(data: &[u8]) -> [u8; 32] {
    let mut h: [u32; 8] = [
        0x6a09e667, 0xbb67ae85, 0x3c6ef372, 0xa54ff53a,
        0x510e527f, 0x9b05688c, 0x1f83d9ab, 0x5be0cd19,
    ];

    let bit_len = (data.len() as u64).wrapping_mul(8);
    let mut padded = Vec::with_capacity(data.len() + 72);
    padded.extend_from_slice(data);
    padded.push(0x80);
    while (padded.len() % 64) != 56 {
        padded.push(0);
    }
    padded.extend_from_slice(&bit_len.to_be_bytes());

    let mut w = [0u32; 64];
    for chunk in padded.chunks_exact(64) {
        for i in 0..16 {
            w[i] = u32::from_be_bytes([
                chunk[i * 4],
                chunk[i * 4 + 1],
                chunk[i * 4 + 2],
                chunk[i * 4 + 3],
            ]);
        }
        for i in 16..64 {
            let s0 = w[i - 15].rotate_right(7) ^ w[i - 15].rotate_right(18) ^ (w[i - 15] >> 3);
            let s1 = w[i - 2].rotate_right(17) ^ w[i - 2].rotate_right(19) ^ (w[i - 2] >> 10);
            w[i] = w[i - 16].wrapping_add(s0).wrapping_add(w[i - 7]).wrapping_add(s1);
        }

        let [mut a, mut b, mut c, mut d, mut e, mut f, mut g, mut hh] = h;
        for i in 0..64 {
            let s1 = e.rotate_right(6) ^ e.rotate_right(11) ^ e.rotate_right(25);
            let ch = (e & f) ^ ((!e) & g);
            let temp1 = hh
                .wrapping_add(s1)
                .wrapping_add(ch)
                .wrapping_add(SHA256_K[i])
                .wrapping_add(w[i]);
            let s0 = a.rotate_right(2) ^ a.rotate_right(13) ^ a.rotate_right(22);
            let maj = (a & b) ^ (a & c) ^ (b & c);
            let temp2 = s0.wrapping_add(maj);

            hh = g;
            g = f;
            f = e;
            e = d.wrapping_add(temp1);
            d = c;
            c = b;
            b = a;
            a = temp1.wrapping_add(temp2);
        }

        h[0] = h[0].wrapping_add(a);
        h[1] = h[1].wrapping_add(b);
        h[2] = h[2].wrapping_add(c);
        h[3] = h[3].wrapping_add(d);
        h[4] = h[4].wrapping_add(e);
        h[5] = h[5].wrapping_add(f);
        h[6] = h[6].wrapping_add(g);
        h[7] = h[7].wrapping_add(hh);
    }

    let mut out = [0u8; 32];
    for (i, word) in h.iter().enumerate() {
        out[i * 4..i * 4 + 4].copy_from_slice(&word.to_be_bytes());
    }
    out
}

pub fn hmac_sha256_hex(key: &[u8], msg: &[u8]) -> String {
    let mut k_block = [0u8; 64];
    if key.len() > 64 {
        let digest = sha256(key);
        k_block[..32].copy_from_slice(&digest);
    } else {
        k_block[..key.len()].copy_from_slice(key);
    }

    let mut ipad = Vec::with_capacity(64 + msg.len());
    let mut opad = Vec::with_capacity(64 + 32);
    for b in k_block {
        ipad.push(b ^ 0x36);
        opad.push(b ^ 0x5c);
    }
    ipad.extend_from_slice(msg);
    let inner = sha256(&ipad);
    opad.extend_from_slice(&inner);
    let outer = sha256(&opad);

    let mut hex = String::with_capacity(64);
    for b in outer {
        use std::fmt::Write;
        let _ = write!(hex, "{b:02x}");
    }
    hex
}

fn constant_time_eq(a: &[u8], b: &[u8]) -> bool {
    if a.len() != b.len() {
        return false;
    }
    let mut diff: u8 = 0;
    for (&x, &y) in a.iter().zip(b.iter()) {
        diff |= x ^ y;
    }
    diff == 0
}

// =========================================================================
// Lightweight JSON value extractor for GitHub Webhook payloads
// =========================================================================

struct JsonCursor<'a> {
    bytes: &'a [u8],
    pos: usize,
}

impl<'a> JsonCursor<'a> {
    fn new(s: &'a str) -> Self {
        Self { bytes: s.as_bytes(), pos: 0 }
    }

    fn skip_ws(&mut self) {
        while self.pos < self.bytes.len() && self.bytes[self.pos].is_ascii_whitespace() {
            self.pos += 1;
        }
    }

    fn peek(&mut self) -> Option<u8> {
        self.skip_ws();
        self.bytes.get(self.pos).copied()
    }

    fn parse_string(&mut self) -> Option<String> {
        self.skip_ws();
        if self.bytes.get(self.pos) != Some(&b'"') {
            return None;
        }
        self.pos += 1;
        let mut out = String::new();
        while self.pos < self.bytes.len() {
            let b = self.bytes[self.pos];
            self.pos += 1;
            match b {
                b'"' => return Some(out),
                b'\\' => {
                    if self.pos >= self.bytes.len() {
                        return None;
                    }
                    let esc = self.bytes[self.pos];
                    self.pos += 1;
                    match esc {
                        b'"' => out.push('"'),
                        b'\\' => out.push('\\'),
                        b'/' => out.push('/'),
                        b'b' => out.push('\x08'),
                        b'f' => out.push('\x0c'),
                        b'n' => out.push('\n'),
                        b'r' => out.push('\r'),
                        b't' => out.push('\t'),
                        b'u' if self.pos + 4 <= self.bytes.len() => {
                            let hex_str = std::str::from_utf8(&self.bytes[self.pos..self.pos + 4]).ok()?;
                            self.pos += 4;
                            if let Ok(cp) = u32::from_str_radix(hex_str, 16) {
                                if let Some(ch) = char::from_u32(cp) {
                                    out.push(ch);
                                }
                            }
                        }
                        _ => out.push(esc as char),
                    }
                }
                _ => {
                    let start = self.pos - 1;
                    while self.pos < self.bytes.len()
                        && self.bytes[self.pos] != b'"'
                        && self.bytes[self.pos] != b'\\'
                    {
                        self.pos += 1;
                    }
                    out.push_str(&String::from_utf8_lossy(&self.bytes[start..self.pos]));
                }
            }
        }
        None
    }

    fn parse_primitive(&mut self) -> Option<String> {
        self.skip_ws();
        let start = self.pos;
        while self.pos < self.bytes.len() {
            let b = self.bytes[self.pos];
            if b == b',' || b == b'}' || b == b']' || b.is_ascii_whitespace() {
                break;
            }
            self.pos += 1;
        }
        if self.pos == start {
            return None;
        }
        Some(String::from_utf8_lossy(&self.bytes[start..self.pos]).into_owned())
    }

    fn skip_value(&mut self) -> bool {
        match self.peek() {
            Some(b'"') => self.parse_string().is_some(),
            Some(b'{') => {
                self.pos += 1;
                if self.peek() == Some(b'}') {
                    self.pos += 1;
                    return true;
                }
                loop {
                    if self.parse_string().is_none() {
                        return false;
                    }
                    if self.peek() != Some(b':') {
                        return false;
                    }
                    self.pos += 1;
                    if !self.skip_value() {
                        return false;
                    }
                    match self.peek() {
                        Some(b',') => self.pos += 1,
                        Some(b'}') => {
                            self.pos += 1;
                            return true;
                        }
                        _ => return false,
                    }
                }
            }
            Some(b'[') => {
                self.pos += 1;
                if self.peek() == Some(b']') {
                    self.pos += 1;
                    return true;
                }
                loop {
                    if !self.skip_value() {
                        return false;
                    }
                    match self.peek() {
                        Some(b',') => self.pos += 1,
                        Some(b']') => {
                            self.pos += 1;
                            return true;
                        }
                        _ => return false,
                    }
                }
            }
            Some(_) => self.parse_primitive().is_some(),
            None => false,
        }
    }

    /// Extract a string or number scalar from an object at a specific key.
    fn extract_object_scalar(&mut self, target_key: &str) -> Option<String> {
        if self.peek() != Some(b'{') {
            return None;
        }
        self.pos += 1;
        if self.peek() == Some(b'}') {
            self.pos += 1;
            return None;
        }
        let mut found: Option<String> = None;
        loop {
            let key = self.parse_string()?;
            if self.peek() != Some(b':') {
                return None;
            }
            self.pos += 1;
            if key == target_key && found.is_none() {
                match self.peek() {
                    Some(b'"') => found = self.parse_string(),
                    Some(b'{') | Some(b'[') => {
                        if !self.skip_value() {
                            return None;
                        }
                    }
                    Some(_) => found = self.parse_primitive(),
                    None => return None,
                }
            } else if !self.skip_value() {
                return None;
            }
            match self.peek() {
                Some(b',') => self.pos += 1,
                Some(b'}') => {
                    self.pos += 1;
                    return found;
                }
                _ => return None,
            }
        }
    }
}

struct WebhookFields {
    installation_id: String,
    repo_full_name: String,
    branch: String,
}

fn parse_github_webhook_fields(raw_json: &str) -> Option<WebhookFields> {
    let mut cur = JsonCursor::new(raw_json);
    if cur.peek() != Some(b'{') {
        return None;
    }
    cur.pos += 1;
    let mut installation_id = String::new();
    let mut repo_full_name = String::new();
    let mut ref_str = String::new();

    if cur.peek() == Some(b'}') {
        return Some(WebhookFields {
            installation_id,
            repo_full_name,
            branch: String::new(),
        });
    }

    loop {
        let key = cur.parse_string()?;
        if cur.peek() != Some(b':') {
            return None;
        }
        cur.pos += 1;

        match key.as_str() {
            "ref" => {
                if cur.peek() == Some(b'"') {
                    ref_str = cur.parse_string().unwrap_or_default();
                } else if !cur.skip_value() {
                    return None;
                }
            }
            "installation" => {
                if cur.peek() == Some(b'{') {
                    installation_id = cur.extract_object_scalar("id").unwrap_or_default();
                } else if !cur.skip_value() {
                    return None;
                }
            }
            "repository" => {
                if cur.peek() == Some(b'{') {
                    repo_full_name = cur.extract_object_scalar("full_name").unwrap_or_default();
                } else if !cur.skip_value() {
                    return None;
                }
            }
            _ => {
                if !cur.skip_value() {
                    return None;
                }
            }
        }

        match cur.peek() {
            Some(b',') => cur.pos += 1,
            Some(b'}') => {
                break;
            }
            _ => return None,
        }
    }

    let branch = ref_str
        .strip_prefix("refs/heads/")
        .unwrap_or("")
        .to_string();

    Some(WebhookFields {
        installation_id,
        repo_full_name,
        branch,
    })
}

/// Subcommand: `github-webhook-match <payload_file> <signature_256> <secret> <event_type> <users_data_dir> [<target_user>]`
/// Exit codes:
/// - 43: invalid HMAC-SHA256 signature
/// - 44: invalid JSON payload
/// - 0: prints `META\t<repo>\t<branch>` and `MATCH\t<user>\t<domain>\t<branch>` lines
pub fn cmd_github_webhook_match(args: &[String]) -> i32 {
    if args.len() < 5 {
        eprintln!("Usage: hestia-core github-webhook-match <payload_file> <signature_256> <secret> <event_type> <users_data_dir> [<target_user>]");
        return 2;
    }
    let payload_file = &args[0];
    let signature_256 = &args[1];
    let secret = &args[2];
    let event_type = &args[3];
    let users_data_dir = Path::new(&args[4]);
    let target_user = args.get(5).map(String::as_str).unwrap_or("");

    let Ok(raw_bytes) = fs::read(payload_file) else {
        return 44;
    };

    if secret.is_empty() {
        return 43;
    }
    let expected = format!("sha256={}", hmac_sha256_hex(secret.as_bytes(), &raw_bytes));
    if !constant_time_eq(expected.as_bytes(), signature_256.as_bytes()) {
        return 43;
    }

    let raw_str = String::from_utf8_lossy(&raw_bytes);
    let Some(fields) = parse_github_webhook_fields(&raw_str) else {
        return 44;
    };

    if event_type != "push" {
        println!("META\t{}\t{}", fields.repo_full_name, fields.branch);
        return 0;
    }

    println!("META\t{}\t{}", fields.repo_full_name, fields.branch);

    if fields.installation_id.is_empty() || fields.repo_full_name.is_empty() || fields.branch.is_empty() {
        return 0;
    }

    let repo_lower = fields.repo_full_name.to_ascii_lowercase();

    let Ok(entries) = fs::read_dir(users_data_dir) else {
        return 0;
    };

    for entry in entries.flatten() {
        let user_dir = entry.path();
        if !user_dir.is_dir() {
            continue;
        }
        let u = entry.file_name().to_string_lossy().into_owned();
        if !target_user.is_empty() && u != target_user {
            continue;
        }

        let gh_conf_path = user_dir.join("github.conf");
        let git_conf_path = user_dir.join("git.conf");
        if !gh_conf_path.is_file() || !git_conf_path.is_file() {
            continue;
        }

        let gh_rec = parse_conf_file(&gh_conf_path);
        if gh_rec.get("INSTALLATION_ID").map(String::as_str).unwrap_or("") != fields.installation_id {
            continue;
        }

        let Ok(git_content) = fs::read_to_string(&git_conf_path) else {
            continue;
        };
        for raw_line in git_content.lines() {
            let line = raw_line.trim();
            if line.is_empty() {
                continue;
            }
            let rec = kv::parse_record(line);
            let get = |k: &str| rec.get(k).map(String::as_str).unwrap_or("");
            if get("AUTH_TYPE") != "github_app" {
                continue;
            }
            let auto_deploy = get("AUTO_DEPLOY");
            if !auto_deploy.is_empty() && auto_deploy != "yes" {
                continue;
            }
            let branch = get("BRANCH");
            if branch != fields.branch {
                continue;
            }
            let domain = get("DOMAIN");
            if domain.is_empty() {
                continue;
            }
            if normalize_github_repo(get("REPO")) == repo_lower {
                println!("MATCH\t{u}\t{domain}\t{branch}");
            }
        }
    }

    0
}

#[cfg(test)]
mod tests {
    use super::*;
    use std::env;
    use std::process;

    #[test]
    fn hmac_sha256_matches_rfc4231_vector() {
        // RFC 4231 Test Case 2: key = "Jefe", data = "what do ya want for nothing?"
        let mac = hmac_sha256_hex(b"Jefe", b"what do ya want for nothing?");
        assert_eq!(
            mac,
            "5bdcc146bf60754e6a042426089575c75a003f089d2739839dec58b964ec3843"
        );
    }

    #[test]
    fn normalizes_github_urls() {
        assert_eq!(
            normalize_github_repo("https://github.com/Pirulug/HestiaCP.git"),
            "pirulug/hestiacp"
        );
        assert_eq!(
            normalize_github_repo("git@github.com:Pirulug/HestiaCP.git"),
            "pirulug/hestiacp"
        );
    }

    #[test]
    fn parses_webhook_payload_and_matches_signature() {
        let dir = env::temp_dir().join(format!("hestia_gh_wh_test_{}", process::id()));
        let users_dir = dir.join("users");
        let alice_dir = users_dir.join("alice");
        fs::create_dir_all(&alice_dir).unwrap();

        fs::write(
            alice_dir.join("github.conf"),
            "INSTALLATION_ID='123456'\nACCOUNT_LOGIN='alice'\n",
        )
        .unwrap();
        fs::write(
            alice_dir.join("git.conf"),
            "DOMAIN='app.example.com' REPO='https://github.com/Alice/Demo.git' BRANCH='main' AUTH_TYPE='github_app' AUTO_DEPLOY='yes'\n",
        )
        .unwrap();

        let payload = r#"{"ref":"refs/heads/main","repository":{"id":1,"full_name":"Alice/Demo","private":true},"installation":{"id":123456}}"#;
        let payload_path = dir.join("payload.json");
        fs::write(&payload_path, payload).unwrap();

        let secret = "super-secret-key";
        let valid_sig = format!("sha256={}", hmac_sha256_hex(secret.as_bytes(), payload.as_bytes()));

        // Valid signature
        let code = cmd_github_webhook_match(&[
            payload_path.to_string_lossy().into_owned(),
            valid_sig,
            secret.to_string(),
            "push".to_string(),
            users_dir.to_string_lossy().into_owned(),
        ]);
        assert_eq!(code, 0);

        // Invalid signature -> 43
        let bad_code = cmd_github_webhook_match(&[
            payload_path.to_string_lossy().into_owned(),
            "sha256=0000".to_string(),
            secret.to_string(),
            "push".to_string(),
            users_dir.to_string_lossy().into_owned(),
        ]);
        assert_eq!(bad_code, 43);

        let _ = fs::remove_dir_all(&dir);
    }

    #[test]
    fn git_logs_json_reads_status_and_logs() {
        let dir = env::temp_dir().join(format!("hestia_git_logs_test_{}", process::id()));
        let log_dir = dir.join("log");
        fs::create_dir_all(&log_dir).unwrap();
        let conf = dir.join("git.conf");
        fs::write(
            &conf,
            "DOMAIN='demo.com' LAST_DEPLOY_STATUS='success' LAST_DEPLOY_DURATION='12' LAST_COMMIT='abc1234' LAST_COMMIT_MSG='Init' LAST_COMMIT_AUTHOR='Dev' DATE='2026-01-01' TIME='12:00:00'\n",
        )
        .unwrap();
        fs::write(log_dir.join("git_build.log"), "step 1\nstep 2\n").unwrap();
        fs::write(log_dir.join("git_webhook.log"), "hook ok\n").unwrap();

        let code = cmd_git_logs_json(&[
            conf.to_string_lossy().into_owned(),
            "demo.com".to_string(),
            log_dir.to_string_lossy().into_owned(),
        ]);
        assert_eq!(code, 0);

        let _ = fs::remove_dir_all(&dir);
    }
}
