(function ($, api, config) {
 'use strict';
 if (!config || !Array.isArray(config.colors)) return;
 var palette = config.colors;
 function colorFor(entry) {
  var setting = api(entry.id), value = setting ? setting.get() : entry.color;
  return /^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i.test(value || '') ? value : entry.fallback;
 }
 function refresh() {
  $('.ep-brand-swatches button').each(function () {
   var button = $(this), entry = palette[Number(button.attr('data-brand-index'))];
   if (!entry) return;
   var color = colorFor(entry), label = entry.name + ': ' + config.label.replace('%s', color);
   button.css('backgroundColor', color).attr({'aria-label':label,title:label});
  });
 }
 function addSwatches(control) {
  if (control.params.type !== 'color' || !control.setting) return;
  var box = control.container;
  if (!box || box.find('.ep-brand-swatches').length) return;
  var row = $('<div class="ep-brand-swatches"/>').css({display:'flex',flexWrap:'wrap',gap:'5px',margin:'8px 0'});
  palette.forEach(function (entry, index) {
   $('<button type="button"/>').attr('data-brand-index',index).css({width:'22px',height:'22px',border:'1px solid #777',borderRadius:'3px',cursor:'pointer'}).on('click',function(){control.setting.set(colorFor(entry));}).appendTo(row);
  });
  box.append(row);
  refresh();
 }
 api.bind('ready',function(){
  palette.forEach(function(entry){api(entry.id,function(setting){setting.bind(refresh);refresh();});});
  api.control.each(addSwatches);
  api.control.bind('add',function(control){control.deferred.embedded.done(function(){addSwatches(control);});});
 });
})(jQuery, wp.customize, window.nvsForgeBrandPresets);
