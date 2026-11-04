/* Render-blocking on purpose, kept tiny: the Ctrl/Cmd hint must be right at first paint, which deferred
 * JS cannot do (the theme needs no such script: it is server-rendered from the cookie). External because
 * the CSP is script-src 'self' with no nonce; the markup ships Ctrl, right for most visitors without JS. */
(function () {
  var p = (navigator.userAgentData && navigator.userAgentData.platform) || navigator.platform || '';
  if (/mac|iphone|ipad|ipod/i.test(p)) document.documentElement.classList.add('is-apple');
})();
