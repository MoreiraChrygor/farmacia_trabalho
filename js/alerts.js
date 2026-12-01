// Funções simples de alerta usando SweetAlert2.
// No HTML, carregue primeiro a biblioteca e depois este arquivo:
// <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
// <script src="js/alerts.js"></script>

function mostrarAlerta(titulo, mensagem = "", icone = "info") {
  if (typeof Swal === "undefined") {
    console.error("SweetAlert2 não foi carregado.");
    return;
  }

  return Swal.fire({
    title: titulo,
    text: mensagem,
    icon: icone,
    confirmButtonText: "OK"
  });
}

function confirmarAcao(titulo, mensagem = "Deseja continuar?") {
  if (typeof Swal === "undefined") {
    console.error("SweetAlert2 não foi carregado.");
    return Promise.resolve({ isConfirmed: false });
  }

  return Swal.fire({
    title: titulo,
    text: mensagem,
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
    reverseButtons: true
  });
}
