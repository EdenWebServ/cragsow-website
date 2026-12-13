/* Crag Sow: GoatCounter click tracking (cookie-free).
   Every outbound link, email link and download is counted as an event,
   and on /links every button is counted. Events show in the GoatCounter
   dashboard as e.g. "links › Instagram" or "home › Play on SoundCloud". */
(function () {
  var page = location.pathname.replace(/\.html$/, '').replace(/^\/|\/$/g, '') || 'home';
  if (page === 'index') page = 'home';
  var isLinks = page === 'links';

  function label(a) {
    var b = a.querySelector('b');
    var t = (b ? b.textContent : a.textContent) || a.getAttribute('aria-label') || a.href;
    return t.replace(/\s+/g, ' ').trim().slice(0, 60);
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || !window.goatcounter || !window.goatcounter.count) return;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#') return;
    var url = new URL(a.href, location.href);
    var outbound = url.hostname && url.hostname.replace(/^www\./, '') !== location.hostname.replace(/^www\./, '');
    var mail = url.protocol === 'mailto:' || url.protocol === 'tel:';
    var file = /\.(pdf|zip)$/i.test(url.pathname);
    if (!(outbound || mail || file || isLinks)) return;
    window.goatcounter.count({
      path: page + ' › ' + label(a),
      title: mail ? url.protocol.slice(0, -1) : url.href,
      event: true
    });
  });
})();
