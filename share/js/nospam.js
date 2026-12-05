function convertMailtoSpans() {
	var e = document.getElementsByTagName('span');
	var spans = [];
	for (var i = 0; i < e.length; i++) {
		if (e[i].className == 'mailto') spans.push(e[i]);
	}
	for (var i = 0; i < spans.length; i++) {
		var span = spans[i];
		var addr = span.innerHTML.replace(/ at /, '@');
		var t = new Array();
		t = span.title.split('#');
		// a title that only repeats the disguised address is no link text; then the real address is shown
		var title = (t[0] === span.innerHTML) ? '' : t[0];
		var text = t[1];
		if (t.length > 1) {
			addr = addr + '?' + text;
		}
		var a = document.createElement('a');
		a.href = 'mailto:' + addr;
		// the hint of the link; "data-hint" for the own tooltip of the PHP pages, "title" for the static pages
		var receiver = addr.split('?')[0];
		var hint = (window.location.pathname.indexOf('/eng/') < 0)
			? '\u00d6ffnet dein E-Mail-Programm mit einer neuen Nachricht an ' + receiver + '.'
			: 'Opens your e-mail program with a new message to ' + receiver + '.';
		a.title = hint;
		a.setAttribute('data-hint', hint);
		if (title !== '') {
			a.appendChild(document.createTextNode(title));
		} else {
			a.appendChild(document.createTextNode(addr));
		}
		span.parentNode.insertBefore(a, span);
		span.parentNode.removeChild(span);
	}
}
if (window.addEventListener) {
	window.addEventListener('load', convertMailtoSpans, false);
}
else if (window.attachEvent) {
	window.attachEvent('onload', convertMailtoSpans);
}