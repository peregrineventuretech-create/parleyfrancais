(() => {
	const toggle = document.querySelector(".menu-toggle");
	const nav = document.querySelector(".primary-nav");

	if (toggle && nav) {
		toggle.addEventListener("click", () => {
			const open = nav.classList.toggle("active");
			toggle.setAttribute("aria-expanded", open ? "true" : "false");
		});
	}
})();
