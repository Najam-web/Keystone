// var swiper1 = new Swiper(".home-slider", {
//   loop: false,
//   pagination: {
//     el: ".swiper-pagination",
//     type: "fraction",
//   },
//   navigation: {
//     nextEl: ".swiper-button-next",
//     prevEl: ".swiper-button-prev",
//   },
// });



var swiper2 = new Swiper(".half-slider", {
  loop: false,
  slidesPerView: 1.1,
  spaceBetween: 15,
  pagination: {
    el: ".swiper-pagination",
    type: "fraction",
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    320: {
      slidesPerView: 1.05,
      spaceBetween: 10,
    },
    640: {
      slidesPerView: 1.1,
      spaceBetween: 15,
    },
    768: {
      slidesPerView: 1.1,
      spaceBetween: 15,
    },
    1024: {
      slidesPerView: 1.1,
      spaceBetween: 15,
    },
  },
});

var swiper3 = new Swiper(".two-slider", {
  loop: false,
  slidesPerView: 1,
  spaceBetween: 15,
  pagination: {
    el: ".swiper-pagination",
    type: "fraction",
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    320: {
      slidesPerView: 1.05,
      spaceBetween: 10,
    },
    640: {
      slidesPerView: 1,
      spaceBetween: 10,
    },
    768: {
      slidesPerView: 2,
      spaceBetween: 15,
    },
    1024: {
      slidesPerView: 2,
      spaceBetween: 15,
    },
  },
});



var swiper4 = new Swiper(".two-half-slider", {
  loop: false,
  slidesPerView: 1.1,
  spaceBetween: 15,
  pagination: {
    el: ".swiper-pagination",
    type: "fraction",
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    320: {
      slidesPerView: 1,
      spaceBetween: 30,
      grid: {
        rows: 1,
        fill: 'row',
      },
    },
    640: {
      slidesPerView: 1,
      spaceBetween: 10,
    },
    768: {
      slidesPerView: 1.1,
      spaceBetween: 15,
    },
    1024: {
      slidesPerView: 2.1,
      spaceBetween: 15,
    },
  },
});

var swiper04 = new Swiper(".two-grid-slider", {
  slidesPerView: 1,
  grid: {
    rows: 2,
    fill: 'row',
  },
  spaceBetween: 30,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});



var swiper5 = new Swiper(".two_slider", {
  slidesPerView: 3,
  grid: {
    rows: 2,
    fill: 'row',
  },
  breakpoints: {
  320: {
    slidesPerView: 1,
    spaceBetween: 30,
    grid: {
      rows: 2,
      fill: 'row',
    },
  },
  640: {
    slidesPerView: 1,
    spaceBetween: 20,
    grid: {
      rows: 2,
      fill: 'row',
    },
  },
  768: {
    slidesPerView: 2,
    spaceBetween: 20,
    grid: {
      rows: 2,
      fill: 'row',
    },
  },
  1024: {
    slidesPerView: 3,
    spaceBetween: 30,
    grid: {
      rows: 2,
      fill: 'row',
    },
  },

  },

  spaceBetween: 30,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

var swiper6 = new Swiper(".one-half", {
  loop: false,
  slidesPerView: 1.4,
  spaceBetween: 15,
  breakpoints: {
    320: {
      slidesPerView: 1,
      spaceBetween: 30,
      grid: {
        rows: 2,
        fill: 'row',
      },
    },
    320: {
      slidesPerView: 1,
  spaceBetween: 15,
    },
    768: {
      slidesPerView: 1.1,
      spaceBetween: 15,
    },
    1024: {
      slidesPerView: 1.4,
      spaceBetween: 15,
    },
  },
  pagination: {
    el: ".swiper-pagination",
    type: "fraction",
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

var swiper7 = new Swiper(".single-slider", {
  loop: false,
  slidesPerView: 1,
  spaceBetween: 15,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});



const video = document.getElementById('myVideo');
const playButton = document.getElementById('playButton');

playButton.addEventListener('click', () => {
  video.play();
  playButton.classList.add('hide');
});

video.addEventListener('ended', () => {
  playButton.classList.remove('hide');
});













