(function () {
  'use strict';

  var questions = document.querySelectorAll('.faq-item');
  questions.forEach(function (current) {
    current.addEventListener('toggle', function () {
      if (!current.open) return;
      questions.forEach(function (other) {
        if (other !== current && other.open) other.open = false;
      });
    });
  });
}());
