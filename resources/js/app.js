// Marca que JavaScript está activo (permite estilos que solo aplican con JS).
// Además evita que Vite genere un archivo vacío: el extractor de InfinityFree
// omite los archivos de 0 bytes y la página daría un error 404.
document.documentElement.classList.add('js');
