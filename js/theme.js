(() => {
  const key = "farmacia-tema";
  const root = document.documentElement;
  const apply = theme => {
    root.dataset.theme = theme;
    const button = document.querySelector("[data-theme-toggle]");
    if (button) {
      const dark = theme === "dark";
      button.textContent = dark ? "☀️ Modo claro" : "🌙 Modo escuro";
      button.setAttribute("aria-label", dark ? "Ativar modo claro" : "Ativar modo escuro");
      button.setAttribute("aria-pressed", String(dark));
    }
  };
  apply(localStorage.getItem(key) === "dark" ? "dark" : "light");
  document.addEventListener("click", event => {
    const button = event.target.closest("[data-theme-toggle]");
    if (!button) return;
    const theme = root.dataset.theme === "dark" ? "light" : "dark";
    localStorage.setItem(key, theme);
    apply(theme);
    if (typeof mostrarToast === "function") mostrarToast("Tema alterado", theme === "dark" ? "Modo escuro ativado." : "Modo claro ativado.", "success");
  });
  const params = new URLSearchParams(location.search);
  if (params.get("ok") === "1" && typeof mostrarToast === "function") {
    mostrarToast("Operação concluída", "Os dados foram processados com sucesso.", "success");
    params.delete("ok");
    const query = params.toString();
    history.replaceState({}, "", location.pathname + (query ? "?" + query : "") + location.hash);
  }
})();
