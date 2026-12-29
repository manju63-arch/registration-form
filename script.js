$(function () {
  const $form = $('#regForm'), $result = $('#result');

  function check(el) {
    const v = el.type === 'checkbox' ? el.checked : $.trim(el.value);
    let msg = '';
    if (!v) msg = 'This field is required.';
    else if (el.name === 'name' && !/^[A-Za-z .]{2,60}$/.test(v)) msg = 'Use letters, spaces and dots only.';
    else if (el.name === 'phone' && !/^[6-9]\d{9}$/.test(v)) msg = 'Enter a 10-digit mobile number.';
    else if (el.type === 'email' && !/^\S+@\S+\.\S+$/.test(v)) msg = 'Enter a valid email address.';
    else if (el.name === 'percentage' && (v < 0 || v > 100)) msg = 'Enter a value from 0 to 100.';
    else if (el.name === 'dob' && new Date(v) >= new Date()) msg = 'Date must be in the past.';
    $(el).toggleClass('invalid', !!msg).closest('label').find('small').text(msg);
    return !msg;
  }

  $form.on('change', 'input,select,textarea', function () { check(this); });

  $form.on('submit', function (e) {
    e.preventDefault();
    let ok = true;
    $form.find('input,select,textarea').each(function () { ok = check(this) && ok; });
    if (!ok) { $form.find('.invalid').first().focus(); return; }

    const $btn = $form.find('[type=submit]').prop('disabled', true);
    $.post('process.php', $form.serialize())
      .done(function (html) { $form.hide(); $result.html(html); window.scrollTo(0, 0); })
      .fail(function (xhr) { $result.html(xhr.status === 422 ? xhr.responseText : '<p class="fail">Could not reach the server. Try again.</p>'); })
      .always(function () { $btn.prop('disabled', false); });
  });

  $form.on('reset', function () { $form.find('small').text(''); $form.find('.invalid').removeClass('invalid'); $result.empty(); });
  $result.on('click', '#print', function () { window.print(); });
  $result.on('click', '#again', function () { $form[0].reset(); $form.show(); });
});
