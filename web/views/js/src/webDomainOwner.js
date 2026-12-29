// Modal handler for transferring web domain ownership (admin only)
export default function handleWebDomainOwner() {
	const dialog = document.querySelector(".js-owner-modal");
	if (!dialog) {
		return;
	}

	const openButtons = document.querySelectorAll(".js-open-owner-modal");
	const closeButtons = dialog.querySelectorAll(".js-owner-modal-close");
	const domainInput = dialog.querySelector(".js-owner-domain-input");
	const currentInput = dialog.querySelector(".js-owner-current-input");
	const domainLabel = dialog.querySelector(".js-owner-domain-label");
	const currentLabel = dialog.querySelector(".js-owner-current-label");
	const targetSelect = dialog.querySelector(".js-owner-target-select");

	function openModal(domain, owner) {
		if (domainInput) {
			domainInput.value = domain;
		}
		if (currentInput) {
			currentInput.value = owner;
		}
		if (domainLabel) {
			domainLabel.textContent = domain;
		}
		if (currentLabel) {
			currentLabel.textContent = owner;
		}

		if (targetSelect) {
			let firstAvailable = null;
			Array.from(targetSelect.options).forEach((opt) => {
				const isSameOwner = opt.value === owner;
				opt.disabled = isSameOwner;
				opt.hidden = isSameOwner;
				if (!isSameOwner && !firstAvailable) {
					firstAvailable = opt.value;
				}
			});
			if (firstAvailable !== null) {
				targetSelect.value = firstAvailable;
			}
		}

		if (typeof dialog.showModal === "function") {
			dialog.showModal();
		} else {
			dialog.setAttribute("open", "");
		}
	}

	openButtons.forEach((btn) => {
		btn.addEventListener("click", () => {
			const domain = btn.dataset.domain || "";
			const owner = btn.dataset.owner || "";
			if (!domain) {
				return;
			}
			openModal(domain, owner);
		});
	});

	closeButtons.forEach((btn) => {
		btn.addEventListener("click", () => {
			if (dialog.open) {
				dialog.close();
			}
		});
	});

	dialog.addEventListener("click", (event) => {
		if (event.target === dialog) {
			dialog.close();
		}
	});
}
