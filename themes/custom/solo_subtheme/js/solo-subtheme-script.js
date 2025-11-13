// web/themes/custom/solo_subtheme/js/solo-subtheme-script.js

// Simple sanity log so we know the file is actually executing.
console.log('[Selene] custom script loaded');

document.addEventListener('DOMContentLoaded', function () {
  console.log('[Selene] DOM ready');

  // Make sure drupalSettings is available.
  if (typeof drupalSettings === 'undefined' || !drupalSettings.user) {
    console.warn('[Selene] drupalSettings.user not available');
    return;
  }

  var uid = String(drupalSettings.user.uid || '');
  console.log('[Selene] uid =', uid);

  // Your Selene account user ID:
  var isSelene = uid === '2';

  // Grab ALL pills on the page, just in case there are multiples.
  var pills = document.querySelectorAll('.selene-pill');
  if (!pills.length) {
    console.warn('[Selene] no .selene-pill elements found');
    return;
  }

  pills.forEach(function (pill) {
    // Flip classes.
    pill.classList.toggle('is-online', isSelene);
    pill.classList.toggle('is-offline', !isSelene);

    // Update the text.
    pill.textContent = isSelene ? 'Selene Online' : 'Selene Offline';
  });

  console.log('[Selene] status updated, isSelene =', isSelene);
});
