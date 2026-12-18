<link
  rel="stylesheet"
  type="text/css"
  href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/thin/style.css" />


<?php

// customers styles
$cus_form = "flex flex-col  items-center backdrop-blur-sm rounded-xl h-fit w-fit border-1 border-purple-200 bg-purple-500/20 gap-10 p-10 text-white";
$cus_action_button = "p-3 ring-1 ring-purple-600 cursor-pointer w-fit rounded-lg text-purple-50 hover:bg-purple-600 transition hover:-translate-y-1 hover:scale-110 hover:shadow-lg hover:shadow-purple-400";

// rutas
$form_path = "/student004/hotel/form";
$homePath = "/student004/hotel/";

// Tablas
$table = "table-auto text-center mt-5 w-full";
$table_row_head = "divide-x-1 divide-purple-600/30";
$table_row_data = "border-t-1 border-purple-600/30 hover:bg-purple-600/10 divide-x-1 divide-purple-600/30 [&>td]:p-2";

// Form filtros
$filter = "flex flex-wrap gap-5 p-5 border-1 border-purple-200 rounded-lg";
$filter_input = "flex items-center gap-2";

// Form datos
$form = "[&>article]:mt-5 w-full max-w-full md:max-w-[80vw] lg:max-w-[50vw] grow";
$form_container = "p-5 grow flex  justify-center";
$title = "border-b-1 border-purple-600/30 text-2xl";
$section = "flex flex-col gap-10 mt-5 *:justify-between [&_input]:grow [&>*]:gap-10 [&>*]:flex [&>*]:items-center max-sm:[&>*]:flex-wrap max-sm:[&>*]:gap-3";

// botones
$btn = "px-5 py-3 rounded-lg";
$btn_container = "flex flex-wrap gap-3 justify-around w-[100%] mt-[30%]";
$btn_accept = $btn . " bg-blue-400/30 hover:bg-blue-400/50";
$btn_cancel = $btn . " bg-red-400/30 hover:bg-red-400/50";
$btn_delete = "";
$action_button = "p-1 bg-purple-400/30 hover:cursor-pointer hover:bg-purple-400/40";

// errores
$error_text = "text-red-500/50";

// comando sql ejecutado correctamente / error
$execute_container = "flex flex-col justify-center items-center grow";
$execute_correct = "p-5 bg-green-400/30 rounded-lg text-center ";
$execute_error = "p-5 bg-red-400/30 rounded-lg text-center";

// menu lateral
$menu = "bg-purple-50 flex flex-col p-5 w-auto sticky top-[100px] h-[calc(100vh-100px)] overflow-y-auto min-w-max  [&>details]:mb-3 [&>*>a]:block";
?>

<!-- CSS -->
<style>
  @import url("https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=Manrope:wght@400;500;700&display=swap");

  /* ===== Tema oscuro: cambia aquí los colores ===== */
  :root {
    color-scheme: dark;
    --bg: #0f0d14;
    --surface: #17141f;
    --raised: #211c2c;
    --line: #332c45;
    --text: #ece9f4;
    --muted: #a59dba;
    --accent: #7c3aed;
    --accent-soft: #c4b5fd;
  }

  * {
    box-sizing: border-box;
  }

  body { background: var(--bg) !important; color: var(--text); font-family: "Manrope", system-ui, sans-serif; }
  .brand, h1 { font-family: "Cormorant Garamond", Georgia, serif; letter-spacing: .01em; }
  .brand { font-size: 1.6rem; }

  header nav { background: var(--surface) !important; border-bottom: 1px solid var(--accent); box-shadow: 0 8px 24px rgb(0 0 0 / .45) !important; }
  header select { background: var(--surface) !important; }
  footer { background: var(--surface) !important; border-top: 1px solid var(--line); }

  aside { background: var(--surface) !important; border-right: 1px solid var(--line); }
  aside summary, aside > a { cursor: pointer; padding: 8px 10px; border-radius: 8px; }
  aside details a { padding: 6px 10px 6px 26px; color: var(--muted); border-radius: 8px; }
  aside summary:hover, aside a:hover { background: var(--raised); color: var(--text); }
  aside summary::marker { color: var(--accent-soft); }

  input:not([type="submit"], [type="checkbox"]), select, textarea {
    background: var(--raised); color: var(--text);
    border: 1px solid var(--line); border-radius: 10px; padding: 8px 10px;
  }
  option { background: var(--raised); color: var(--text); }
  input[type="checkbox"] { accent-color: var(--accent); }
  input[type="submit"] { background: var(--accent); color: #fff; border-radius: 10px; cursor: pointer; }
  input[type="submit"]:hover { background: #6d28d9; }
  :focus-visible { outline: 2px solid var(--accent-soft) !important; outline-offset: 2px; }

  table { background: var(--surface); }
  thead th { background: var(--raised); color: var(--muted); padding: 10px; font-weight: 500; }
  tbody td { border-color: var(--line) !important; }

  .search-bar { flex-wrap: wrap; align-items: end; gap: 16px; padding: 20px; background: var(--surface); border-bottom: 1px solid var(--line); }
  .search-bar label { gap: 8px; }
  .hero-form { align-self: center; align-items: stretch; width: min(100%, 24rem); gap: 1.25rem; padding: 2rem; background: rgb(23 20 31 / .85); border-color: var(--line); }
  .hero-form label { display: flex; flex-direction: column; gap: 6px; color: var(--muted); }
  .hero-form input[type="submit"] { width: 100%; }

  .landscape {
    background: linear-gradient(rgb(15 13 20 / .25), rgb(15 13 20 / .75)),
      url("/student004/hotel/asset/img/hotel-landscape.jpg");
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
  }


  /* ===== Responsive ===== */
  main > * { min-width: 0; }
  /* img { max-width: 100%; } */

  @media (max-width: 1023.98px) {
    main table { display: block; max-width: 100%; overflow-x: auto; white-space: nowrap; }
  }

  @media (max-width: 767.98px) {
    header nav { flex-wrap: wrap; gap: .5rem 1rem; padding: .75rem 1rem !important; }
    header nav img { max-width: 1rem; }
    .brand { font-size: 1.3rem; }
    #menu-toggle { display: inline-flex !important; }

    aside {
      position: fixed; top: var(--hdr, 4.5rem); bottom: 0; left: 0; z-index: 25;
      width: min(80vw, 18rem); height: auto; min-width: 0;
      transform: translateX(-100%); transition: transform .2s ease;
    }
    aside.open { transform: none; box-shadow: 0 0 40px rgb(0 0 0 / .7); }

    .landscape { padding: 1.5rem 1rem; }
    .hero-form { padding: 1.25rem; }
    .search-bar { flex-direction: column; align-items: stretch; }
    .search-bar label { display: flex; flex-direction: column; width: 100%; }

    main form .flex:not(.flex-col) { flex-wrap: wrap; }
    input, select, textarea { font-size: 16px; max-width: 100%; }

    .list-extra input[type="number"] { width: 100% !important; min-width: 0; }
    .list-extra section { width: auto !important; }
  }

  #menu-toggle { display: none; }
  @media (min-width: 768px) { #menu-toggle { display: none !important; } }

  @utility side-menu {
    @apply bg-purple-50 flex flex-col p-5 w-auto sticky top-[100px] h-[calc(100vh-100px)] overflow-y-auto min-w-max [&>details]:mb-3 [&>*>a]:block;
  }
</style>

<!-- JS -->
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector("header");
    const menu = document.querySelector("aside");
    const toggle = document.getElementById("menu-toggle");
    const setHeaderHeight = () => document.documentElement.style.setProperty("--hdr", header.offsetHeight + "px");
    setHeaderHeight();
    window.addEventListener("resize", setHeaderHeight);
    if (!menu || !toggle) return;
    const setOpen = (open) => {
      menu.classList.toggle("open", open);
      toggle.setAttribute("aria-expanded", open);
    };
    toggle.addEventListener("click", () => setOpen(!menu.classList.contains("open")));
    document.addEventListener("keydown", (e) => e.key === "Escape" && setOpen(false));
    document.querySelector("main").addEventListener("click", (e) => !menu.contains(e.target) && setOpen(false));
  });

  function cancelBtn(btn) {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      window.location.href = "<?= $homePath ?>";
    });
  }
</script>