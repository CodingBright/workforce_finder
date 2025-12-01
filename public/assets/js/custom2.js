 const images = [
    'images/f1.png', 'images/f2.png', 'images/f3.png', 'images/f4.png',
    'images/f5.png', 'images/f6.png','images/about-img.jpg'
    
  ];

   let currentIndex = 0;

  const photoGrid = document.getElementById('photoGrid');
  const modal = document.getElementById('imageModal');
  const modalImage = document.getElementById('modalImage');

  // Render photo grid
  images.slice(0, 4).forEach((img, index) => {
    const col = document.createElement('div');
    col.className = 'col-6';

    const div = document.createElement('div');
    div.className = 'photo';
    div.style.backgroundImage = `url('${img}')`;
    div.onclick = () => openModal(index);

    if (index === 3 && images.length > 4) {
      const overlay = document.createElement('div');
      overlay.className = 'more-overlay';
      overlay.innerText = `+${images.length - 4}`;
      div.appendChild(overlay);
    }

    col.appendChild(div);
    photoGrid.appendChild(col);
  });

  // Modal functionality
  function openModal(index) {
    currentIndex = index;
    modal.style.display = 'block';
    updateModalImage();
  }

  function closeModal() {
    modal.style.display = 'none';
  }

  function updateModalImage() {
    modalImage.src = images[currentIndex];
  }

  function prevImage() {
    if (currentIndex > 0) {
      currentIndex--;
      updateModalImage();
    }
  }

  function nextImage() {
    if (currentIndex < images.length - 1) {
      currentIndex++;
      updateModalImage();
    }
  }