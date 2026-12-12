function formatUang(elemenInput, idInputHidden) {
  let angka = elemenInput.value.replace(/[^0-9]/g, "");
  if (idInputHidden) {
    document.getElementById(idInputHidden).value = angka;
  }
  elemenInput.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
