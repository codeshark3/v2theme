(function () {
  'use strict';

  var trigger = document.querySelector('[data-article-share-trigger]');
  var section = document.getElementById('article-share');

  if (!trigger) {
    return;
  }

  trigger.addEventListener('click', function () {
    var url = trigger.getAttribute('data-share-url') || window.location.href;
    var title = trigger.getAttribute('data-share-title') || document.title;

    if (navigator.share) {
      navigator
        .share({ title: title, url: url })
        .catch(function () {
          if (section) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
        });
      return;
    }

    if (section) {
      section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
})();
