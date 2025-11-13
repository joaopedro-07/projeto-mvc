// assets/js/main.js
document.addEventListener('DOMContentLoaded', () => {
  // Animação de entrada
  const cards = document.querySelectorAll('.card.fade-in');
  cards.forEach((c, i) => {
    c.style.animationDelay = `${i * 60}ms`;
  });

  // Botões de exclusão com SweetAlert
  const deleteLinks = document.querySelectorAll('a.btn.danger');
  deleteLinks.forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const url = link.getAttribute('href');

      Swal.fire({
        title: 'Tem certeza?',
        text: 'Você não poderá reverter essa exclusão!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#7c3aed',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = url;
        }
      });
    });
  });

  // Feedbacks de sucesso vindos por query string (ex: ?msg=cadastrado)
  const params = new URLSearchParams(window.location.search);
  const msg = params.get('msg');

  if (msg === 'cadastrado') {
    Swal.fire({
      icon: 'success',
      title: 'Produto cadastrado!',
      showConfirmButton: false,
      timer: 1500
    });
  }

  if (msg === 'editado') {
    Swal.fire({
      icon: 'success',
      title: 'Produto atualizado!',
      showConfirmButton: false,
      timer: 1500
    });
  }

  if (msg === 'excluido') {
    Swal.fire({
      icon: 'success',
      title: 'Produto excluído!',
      showConfirmButton: false,
      timer: 1500
    });
  }
});
