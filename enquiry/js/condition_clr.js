$(document).ready(function() {
  $.statMap = {
    '0' : $([]),
    '1' : $('#stat1'),
    '2' : $('#stat2')
  };

  $('#Father_Status').change(function() {
    // hide all
    $.each($.statMap, function() { $(this).hide(); });
    // show current
    $.statMap[$(this).val()].show();
  }).change();
});

$(document).ready(function() {
  $.momMap = {
    '0' : $([]),
    '1' : $('#mom1'),
    '2' : $('#mom2')
  };

  $('#Mother_Status').change(function() {
    // hide all
    $.each($.momMap, function() { $(this).hide(); });
    // show current
    $.momMap[$(this).val()].show();
  }).change();
});

$(document).ready(function() {
  $.togetherMap = {
    '0' : $([]),
    '1' : $('#together1'),
    '2' : $('#together2')
  };

  $('#Parents_Together').change(function() {
    // hide all
    $.each($.togetherMap, function() { $(this).hide(); });
    // show current
    $.togetherMap[$(this).val()].show();
  }).change();
});

$(document).ready(function() {
  $.divorcedMap = {
    '0' : $([]),
    '1' : $('#divorced1'),
    '3' : $('#divorced2')
  };

  $('#Parents_Divorced').change(function() {
    // hide all
    $.each($.divorcedMap, function() { $(this).hide(); });
    // show current
    $.divorcedMap[$(this).val()].show();
  }).change();
});

$(document).ready(function() {
  $.remarriedMap = {
    '0' : $([]),
    '1' : $('#remarried1'),
    '3' : $('#remarried2')
  };

  $('#Parents_Remarried').change(function() {
    // hide all
    $.each($.remarriedMap, function() { $(this).hide(); });
    // show current
    $.remarriedMap[$(this).val()].show();
  }).change();
});

$(document).ready(function() {
  $.jailMap = {
    '0' : $([]),
    '1' : $('#jail1'),
    '2' : $('#jail2')
  };

  $('#Jailed').change(function() {
    // hide all
    $.each($.jailMap, function() { $(this).hide(); });
    // show current
    $.jailMap[$(this).val()].show();
  }).change();
});

$(document).ready(function() {
  $.sabMap = {
    '0' : $([]),
    '1' : $('#sab1'),
    '2' : $('#sab2')
  };

  $('#Family_Addiction').change(function() {
    // hide all
    $.each($.sabMap, function() { $(this).hide(); });
    // show current
    $.sabMap[$(this).val()].show();
  }).change();
});

