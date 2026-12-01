/* Helpers de alerta usando SweetAlert2. */
function mostrarAlerta(titulo, mensagem = "", icone = "info") {
  if (typeof Swal === "undefined") {
    console.error("SweetAlert2 não foi carregado.");
    return Promise.resolve();
  }
  return Swal.fire({
    title: titulo,
    text: mensagem,
    icon: icone,
    confirmButtonText: "OK",
    confirmButtonColor: "#174b78"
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
    reverseButtons: true,
    confirmButtonColor: "#174b78"
  });
}

function mostrarToast(titulo, mensagem = "", icone = "success") {
  if (typeof Swal === "undefined") return;
  return Swal.fire({
    toast: true,
    position: "top-end",
    icon: icone,
    title: titulo,
    text: mensagem,
    showConfirmButton: false,
    timer: 2200,
    timerProgressBar: true
  });
}
