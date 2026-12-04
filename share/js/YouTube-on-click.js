// #: Name:  "YouTube-on-click.js"
// Videos are embedded only after a click, so that no data goes to YouTube before that. The placeholder is
// written by "To_f_Paragraph" (type "youtube") in "Tools.php"; the video address is in "data-src".
document.addEventListener('click', function (event) {
  var button = event.target.closest ? event.target.closest('.youtube-load') : null;
  if (!button) return;
  var box = button.closest('.youtube-placeholder');
  var src = button.getAttribute('data-src');

  var frame = document.createElement('iframe');
  frame.width = box.getAttribute('data-width');
  frame.height = box.getAttribute('data-height');
  frame.src = src + (src.indexOf('?') < 0 ? '?' : '&') + 'autoplay=1'; // the click already was the wish to play
  frame.title = 'YouTube video player';
  frame.setAttribute('frameborder', '0');
  frame.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
  frame.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
  frame.setAttribute('allowfullscreen', '');

  box.parentNode.replaceChild(frame, box);
});
