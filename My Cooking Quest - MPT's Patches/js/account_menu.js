document.addEventListener('DOMContentLoaded', () => {
  const accountBtn = document.getElementById('accountBtn');
  const accountDropdown = document.getElementById('accountDropdown');

  if (!accountBtn || !accountDropdown) return;

  // Toggle dropdown on avatar click
  accountBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    const isOpen = accountDropdown.classList.toggle('open');
    accountBtn.setAttribute('aria-expanded', isOpen);
  });

  // Prevent clicks inside the dropdown from closing it
  accountDropdown.addEventListener('click', (e) => {
    e.stopPropagation();
  });

  // Close when clicking anywhere else on the page
  document.addEventListener('click', () => {
    accountDropdown.classList.remove('open');
    accountBtn.setAttribute('aria-expanded', 'false');
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      accountDropdown.classList.remove('open');
      accountBtn.setAttribute('aria-expanded', 'false');
    }
  });
});