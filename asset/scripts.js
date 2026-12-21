document.addEventListener("DOMContentLoaded", () => {
  const header = document.querySelector("header");
  const menu = document.querySelector("aside");
  const toggle = document.getElementById("menu-toggle");
  const setHeaderHeight = () =>
    document.documentElement.style.setProperty(
      "--hdr",
      header.offsetHeight + "px",
    );
  setHeaderHeight();
  window.addEventListener("resize", setHeaderHeight);
  if (!menu || !toggle) return;
  const setOpen = (open) => {
    menu.classList.toggle("open", open);
    toggle.setAttribute("aria-expanded", open);
  };
  toggle.addEventListener("click", () =>
    setOpen(!menu.classList.contains("open")),
  );
  document.addEventListener(
    "keydown",
    (e) => e.key === "Escape" && setOpen(false),
  );
  document
    .querySelector("main")
    .addEventListener(
      "click",
      (e) => !menu.contains(e.target) && setOpen(false),
    );
});

function cancelBtn(btn) {
  btn.addEventListener("click", (e) => {
    e.preventDefault();
    window.location.href = "<?= $homePath ?>";
  });
}
