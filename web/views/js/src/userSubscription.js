// Subscription duration selector (add/edit user) and quick-renew modal (list_user)
export default function handleUserSubscription() {
	function formatDateYMD(date) {
		const year = date.getFullYear();
		const month = String(date.getMonth() + 1).padStart(2, "0");
		const day = String(date.getDate()).padStart(2, "0");
		return `${year}-${month}-${day}`;
	}

	function parseDateYMD(value) {
		if (!value || !/^\d{4}-\d{2}-\d{2}$/.test(value)) {
			return null;
		}
		const [y, m, d] = value.split("-").map(Number);
		const dt = new Date(y, m - 1, d);
		if (dt.getFullYear() !== y || dt.getMonth() !== m - 1 || dt.getDate() !== d) {
			return null;
		}
		return dt;
	}

	function addMonths(baseDate, months) {
		const target = new Date(baseDate.getTime());
		const origDay = target.getDate();
		target.setDate(1);
		target.setMonth(target.getMonth() + months);
		const lastDay = new Date(target.getFullYear(), target.getMonth() + 1, 0).getDate();
		target.setDate(Math.min(origDay, lastDay));
		return target;
	}

	function getToday() {
		const now = new Date();
		return new Date(now.getFullYear(), now.getMonth(), now.getDate());
	}

	// 1. Add / Edit user subscription form box
	const box = document.querySelector(".js-subscription-box");
	if (box) {
		const planSelect = box.querySelector(".js-sub-plan");
		const expireGroup = box.querySelector(".js-sub-expire-group");
		const optionsGroup = box.querySelector(".js-sub-options-group");
		const expireInput = box.querySelector(".js-sub-expire");
		const extendButtons = box.querySelectorAll(".js-sub-extend");
		const roleSelect = document.querySelector("#v_role");

		const planMonths = { "1m": 1, "3m": 3, "6m": 6, "12m": 12 };

		function syncVisibility() {
			if (!planSelect) {
				return;
			}
			const isUnlimited = planSelect.value === "unlimited";
			if (expireGroup) {
				expireGroup.hidden = isUnlimited;
			}
			if (optionsGroup) {
				optionsGroup.hidden = isUnlimited;
			}
			if (expireInput) {
				expireInput.required = !isUnlimited;
				if (isUnlimited) {
					expireInput.value = "";
				}
			}
		}

		if (planSelect) {
			planSelect.addEventListener("change", () => {
				const months = planMonths[planSelect.value];
				syncVisibility();
				if (months && expireInput) {
					expireInput.value = formatDateYMD(addMonths(getToday(), months));
				}
			});
			syncVisibility();
		}

		if (expireInput) {
			expireInput.addEventListener("input", () => {
				if (planSelect && expireInput.value) {
					planSelect.value = "custom";
					syncVisibility();
				}
			});
		}

		extendButtons.forEach((btn) => {
			btn.addEventListener("click", () => {
				const months = Number(btn.dataset.months || "1");
				const today = getToday();
				const current = expireInput ? parseDateYMD(expireInput.value) : null;
				const base = current && current > today ? current : today;
				const nextDate = addMonths(base, months);

				if (planSelect) {
					const matchedKey = Object.keys(planMonths).find((k) => planMonths[k] === months);
					planSelect.value = matchedKey || "custom";
				}
				syncVisibility();
				if (expireInput) {
					expireInput.value = formatDateYMD(nextDate);
					expireInput.classList.add("highlighted");
					expireInput.addEventListener(
						"transitionend",
						() => expireInput.classList.remove("highlighted"),
						{ once: true },
					);
				}
			});
		});

		if (roleSelect) {
			const syncRoleVisibility = () => {
				box.hidden = roleSelect.value === "admin";
			};
			roleSelect.addEventListener("change", syncRoleVisibility);
			syncRoleVisibility();
		}
	}

	// 2. Quick-renew modal in list_user
	const modal = document.querySelector(".js-subscription-modal");
	if (modal) {
		const openButtons = document.querySelectorAll(".js-open-subscription-modal");
		const closeButtons = modal.querySelectorAll(".js-sub-modal-close");
		const userInput = modal.querySelector(".js-sub-modal-user-input");
		const actionInput = modal.querySelector(".js-sub-modal-action-input");
		const userLabel = modal.querySelector(".js-sub-modal-user-label");
		const currentExpireLabel = modal.querySelector(".js-sub-modal-current-expire");
		const expireInput = modal.querySelector(".js-sub-modal-expire-input");
		const autoCheckbox = modal.querySelector(".js-sub-modal-auto");
		const graceInput = modal.querySelector(".js-sub-modal-grace");
		const unsuspendWrap = modal.querySelector(".js-sub-modal-unsuspend-wrap");
		const unsuspendCheckbox = modal.querySelector(".js-sub-modal-unsuspend");
		const presetButtons = modal.querySelectorAll(".js-sub-modal-preset");

		let activeCurrentExpire = "";

		function setActivePreset(action) {
			if (actionInput) {
				actionInput.value = action;
			}
			presetButtons.forEach((btn) => {
				btn.classList.toggle("is-selected", btn.dataset.action === action);
			});
		}

		openButtons.forEach((btn) => {
			btn.addEventListener("click", () => {
				const user = btn.dataset.user || "";
				const expire = btn.dataset.expire || "";
				const auto = btn.dataset.auto !== "no";
				const grace = btn.dataset.grace || "0";
				const isSuspended = btn.dataset.suspended === "yes";

				activeCurrentExpire = expire;

				if (userInput) {
					userInput.value = user;
				}
				if (userLabel) {
					userLabel.textContent = user;
				}
				if (currentExpireLabel) {
					currentExpireLabel.textContent = expire && expire !== "unlimited" ? expire : "Ilimitada";
				}
				if (expireInput) {
					expireInput.value = expire && expire !== "unlimited" ? expire : formatDateYMD(addMonths(getToday(), 1));
				}
				if (autoCheckbox) {
					autoCheckbox.checked = auto;
				}
				if (graceInput) {
					graceInput.value = grace;
				}
				if (unsuspendWrap) {
					unsuspendWrap.hidden = !isSuspended;
				}
				if (unsuspendCheckbox) {
					unsuspendCheckbox.checked = isSuspended;
				}

				setActivePreset("custom");

				if (typeof modal.showModal === "function") {
					modal.showModal();
				} else {
					modal.setAttribute("open", "");
				}
			});
		});

		presetButtons.forEach((btn) => {
			btn.addEventListener("click", () => {
				const action = btn.dataset.action || "custom";
				setActivePreset(action);

				const monthsMap = { "+1m": 1, "+3m": 3, "+6m": 6, "+12m": 12 };
				if (action === "unlimited") {
					if (expireInput) {
						expireInput.value = "";
					}
				} else if (monthsMap[action] && expireInput) {
					const today = getToday();
					const parsed = parseDateYMD(activeCurrentExpire);
					const base = parsed && parsed > today ? parsed : today;
					expireInput.value = formatDateYMD(addMonths(base, monthsMap[action]));
				}
			});
		});

		if (expireInput) {
			expireInput.addEventListener("input", () => {
				setActivePreset("custom");
			});
		}

		closeButtons.forEach((btn) => {
			btn.addEventListener("click", () => {
				if (modal.open) {
					modal.close();
				}
			});
		});

		modal.addEventListener("click", (event) => {
			if (event.target === modal) {
				modal.close();
			}
		});
	}
}
