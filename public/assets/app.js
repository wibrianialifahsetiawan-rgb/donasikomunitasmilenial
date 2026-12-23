document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(-5px)';
      setTimeout(() => el.remove(), 300);
    }, 4500);
  });

  const amount = document.querySelector('#amount');
  if (amount) {
    const preview = document.querySelector('.split-preview');
    const update = () => {
      const n = Number(amount.value || 0);
      if (!preview) return;
      const seller = Math.floor(n * .97);
      const cashback = Math.floor(n * .01);
      const donation = n - seller - cashback;
      preview.querySelectorAll('div')[0].querySelector('b').textContent = 'Rp ' + seller.toLocaleString('id-ID');
      preview.querySelectorAll('div')[1].querySelector('b').textContent = 'Rp ' + cashback.toLocaleString('id-ID');
      preview.querySelectorAll('div')[2].querySelector('b').textContent = 'Rp ' + donation.toLocaleString('id-ID');
    };
    amount.addEventListener('input', update);
    update();
  }
});
