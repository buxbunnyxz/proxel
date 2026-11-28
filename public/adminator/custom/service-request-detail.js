import PhotoSwipeLightbox from '../vendor/photoswipe/photoswipe-lightbox.esm.min.js';

document.addEventListener('DOMContentLoaded', () => {
  const gallery = document.getElementById('serviceRequestGallery');
  if (!gallery) return;

  const lightbox = new PhotoSwipeLightbox({
    gallery: '#serviceRequestGallery',
    children: 'a[data-pswp-src]',
    imageClickAction: 'zoom',
    doubleTapAction: 'zoom',
    initialZoomLevel: 'fit',
    secondaryZoomLevel: 1,
    maxZoomLevel: 1,
    pswpModule: () => import('../vendor/photoswipe/photoswipe.esm.min.js')
  });

  lightbox.init();
});
