// #: Name:  "Translate-on-click.js"
// The Google Translate widget is loaded only after a click, so that no data goes to Google before that.
// If a translation is already active (Google sets the cookie "googtrans" when a language is chosen),
// the widget is loaded right away, so the translation stays active on the following pages.
// Non-ASCII characters are written as escapes, because some old static pages are not UTF-8 encoded.
(function () {
  var box = document.getElementById('google_translate_element');
  if (!box) return;

  function load() {
    window.googleTranslateElementInit = function () {
      new google.translate.TranslateElement({ pageLanguage: 'de' }, box.id);
    };
    box.textContent = '';
    var script = document.createElement('script');
    script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
    document.head.appendChild(script);
  }

  if (/(^|;\s*)googtrans=/.test(document.cookie)) {
    load();
    return;
  }

  var button = document.createElement('button');
  button.type = 'button';
  button.className = 'notranslate';
  button.textContent = 'Google Translate';
  button.title = 'Lädt den Übersetzer von Google. Erst dabei werden Daten an Google übertragen.';
  button.style.cssText = 'font-size: inherit; white-space: nowrap; cursor: pointer;';
  button.addEventListener('click', load);
  box.appendChild(button);
})();
