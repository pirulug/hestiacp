export default function handleBackToTop() {
	const button = document.querySelector(".button-floating-top");
	if (!button) {
		return;
	}

	const threshold = 400;
	let ticking = false;

	const updateVisibility = () => {
		button.classList.toggle("is-visible", window.scrollY > threshold);
		ticking = false;
	};

	window.addEventListener(
		"scroll",
		() => {
			if (!ticking) {
				window.requestAnimationFrame(updateVisibility);
				ticking = true;
			}
		},
		{ passive: true },
	);

	button.addEventListener("click", (event) => {
		event.preventDefault();
		window.scrollTo({ top: 0, behavior: "smooth" });
	});

	updateVisibility();
}
