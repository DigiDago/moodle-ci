// Test cases for the Moodle Semgrep rules.

const el = document.querySelector('.block');
// ok: moodle-js-html-injection
el.innerHTML = '';
// ok: moodle-js-html-injection
el.innerHTML = '<p>Static</p>';
// ruleid: moodle-js-html-injection
el.innerHTML = response.html;
// ruleid: moodle-js-html-injection
el.insertAdjacentHTML('beforeend', response.html);
// ruleid: moodle-js-html-injection
$('.block').html(data);
// ok: moodle-js-eval
setTimeout(() => el.remove(), 100);
// ruleid: moodle-js-eval
eval(data);
// ruleid: moodle-js-eval
const fn = new Function('a', data);
