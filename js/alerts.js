function mostrarAlerta(titulo, mensagem = "", icone = "info") {
  if (typeof Swal === "undefined") return Promise.resolve();
  return Swal.fire({title:titulo,text:mensagem,icon:icone,confirmButtonText:"OK",confirmButtonColor:"#174b78"});
}
function confirmarAcao(titulo, mensagem = "Deseja continuar?") {
  if (typeof Swal === "undefined") return Promise.resolve({isConfirmed:false});
  return Swal.fire({title:titulo,text:mensagem,icon:"question",showCancelButton:true,confirmButtonText:"Confirmar",cancelButtonText:"Cancelar",reverseButtons:true,confirmButtonColor:"#174b78"});
}
function mostrarToast(titulo, mensagem = "", icone = "success") {
  if (typeof Swal === "undefined") return;
  return Swal.fire({toast:true,position:"top-end",icon:icone,title:titulo,text:mensagem,showConfirmButton:false,timer:2400,timerProgressBar:true});
}
document.addEventListener("submit", event => {
  const form = event.target;
  if (form.querySelector('[name="excluir_id"]') && typeof confirmarAcao === "function") {
    event.preventDefault();
    confirmarAcao("Excluir paciente?", "Essa ação não poderá ser desfeita.").then(result => {
      if (result.isConfirmed) form.submit();
    });
  }
});
