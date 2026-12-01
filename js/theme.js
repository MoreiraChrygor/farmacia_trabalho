/* Alternância de tema com preferência salva no navegador. */
(() => {
  const chave = "farmacia-tema";
  const raiz = document.documentElement;

  function aplicarTema(tema) {
    raiz.dataset.theme = tema;
    const botao = document.querySelector("[data-theme-toggle]");
    if (botao) {
      const escuro = tema === "dark";
      botao.textContent = escuro ? "☀️ Modo claro" : "🌙 Modo escuro";
      botao.setAttribute("aria-label", escuro ? "Ativar modo claro" : "Ativar modo escuro");
      botao.setAttribute("aria-pressed", String(escuro));
    }
  }

  const salvo = localStorage.getItem(chave);
  aplicarTema(salvo === "dark" ? "dark" : "light");

  document.addEventListener("click", (evento) => {
    const botao = evento.target.closest("[data-theme-toggle]");
    if (!botao) return;
    const proximo = raiz.dataset.theme === "dark" ? "light" : "dark";
    localStorage.setItem(chave, proximo);
    aplicarTema(proximo);
    if (typeof mostrarToast === "function") {
      mostrarToast("Tema alterado", proximo === "dark" ? "Modo escuro ativado." : "Modo claro ativado.", "success");
    }
  });

  document.addEventListener("submit", (evento) => {
    if (!evento.target.matches("form")) return;
    evento.preventDefault();
    if (typeof mostrarAlerta === "function") {
      mostrarAlerta("Backend PHP pendente", "A interface está pronta, mas este formulário ainda precisa ser conectado ao backend PHP para salvar os dados.", "info");
    }
  });
})();
