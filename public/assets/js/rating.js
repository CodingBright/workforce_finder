 const starTotal = 5;
  const starsOuter = document.querySelectorAll('.stars-outer');

  starsOuter.forEach(outer => {
    const rating = parseFloat(outer.getAttribute('data-rating')) || 0;
    const inner = outer.querySelector('.stars-inner');
    const starPercentage = (rating / starTotal) * 100;
    const starPercentageRounded = `${Math.round(starPercentage / 10) * 10}%`;
    inner.style.width = starPercentageRounded;
  });