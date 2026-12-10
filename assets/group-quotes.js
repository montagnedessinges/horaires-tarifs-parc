(function ($) {
    'use strict';
    var config = window.ParcsHTGroupQuotes || null;
    if (!config || !config.visitField || !config.groupField) return;
    function number($form, selector) { var raw = String($form.find(selector).first().val() || '').replace(',', '.'); var value = parseFloat(raw); return isNaN(value) || value < 0 ? 0 : value; }
    function integer($form, selector) { var raw = String($form.find(selector).first().val() || '').trim(); return /^\d+$/.test(raw) ? Number(raw) : 0; }
    function euro(value) { return Number(value).toFixed(2).replace('.', ',') + ' €'; }
    function set($form, selector, value) { $form.find(selector).val(value); }
    function visitYear($form) { var value = String($form.find('[name="' + config.visitField + '"]').val() || ''); var match = value.match(/^(20\d{2})-/); return match ? match[1] : ''; }
    function season($form) { var year = visitYear($form); if (!year || !config.seasons || !config.seasons[year]) return null; var row = config.seasons[year]; return String(row.published || '0') === '1' ? row : null; }
    function messageBox($form) { var $box = $form.find('.parcs-ht-quote-message'); if (!$box.length) { $box = $('<p class="parcs-ht-quote-message" role="status" aria-live="polite"></p>'); $form.find('[name="' + config.visitField + '"]').first().after($box); } return $box; }
    function setPdfFields($form, year, row) { set($form, '[name="devisannee"]', year || ''); set($form, '[name="tarifenfant"]', row ? euro(parseFloat(row.child || 0)) : ''); set($form, '[name="tarifadulte"]', row ? euro(parseFloat(row.adult || 0)) : ''); set($form, '[name="tarifhandicap"]', row ? euro(parseFloat(row.disability || 0)) : ''); set($form, '[name="tarifaccompagnateur"]', row ? euro(parseFloat(row.companion || 0)) : ''); }
    function clearCalculated($form) { set($form, '.nbradultgratuit', '0'); set($form, '.nbradultpayant', '0'); set($form, '.nbrprixenfants', ''); set($form, '.nbrprixadultes', ''); set($form, '.totalprixscolaire', ''); set($form, '.totalprixhandicape', ''); setPdfFields($form, '', null); }
    function currentSeason($form) { var year = visitYear($form); var row = season($form); var $box = messageBox($form); if (!year) { $box.text(''); setPdfFields($form, '', null); return null; } if (!row) { $box.text(config.unavailableMessage || 'Tarifs indisponibles pour cette année.'); clearCalculated($form); return null; } $box.text(''); setPdfFields($form, year, row); return row; }
    function complimentaryAdults(children, adults, ratio, threshold, firstMin) {
        if (children < (Number(firstMin) || 0)) return 0;
        ratio = Math.max(1, parseInt(ratio, 10) || 10);
        threshold = Math.max(1, Math.min(ratio, parseInt(threshold, 10) || 5));
        var whole = Math.floor(children / ratio);
        var remainder = Math.floor(children) % ratio;
        if (remainder >= threshold) whole += 1;
        return Math.min(adults, whole);
    }
    function school($form, isStandard) { var row = currentSeason($form); if (!row) return; var children = number($form, '.nbrenfants'); var adults = number($form, '.nbradultes'); var freeAdults = isStandard ? 0 : complimentaryAdults(children, adults, row.free_adult_children, row.free_adult_round_threshold, row.minimumRule && row.minimumRule.first_free_min); var payingAdults = Math.max(0, adults - freeAdults); var childrenTotal = children * parseFloat(row.child || 0); var adultsTotal = payingAdults * parseFloat(row.adult || 0); set($form, '.nbradultgratuit', freeAdults); set($form, '.nbradultpayant', payingAdults); set($form, '.nbrprixenfants', euro(childrenTotal)); set($form, '.nbrprixadultes', euro(adultsTotal)); set($form, '.totalprixscolaire', euro(childrenTotal + adultsTotal)); }
    function disability($form) { var row = currentSeason($form); if (!row) return; var people = number($form, '.nbrpersohandicape'); var companions = number($form, '.nbraccompa'); set($form, '.totalprixhandicape', euro(people * parseFloat(row.disability || 0) + companions * parseFloat(row.companion || 0))); }
    function minimumStatus($form, row, type) {
        var rule = row && row.minimumRule;
        if (!rule) return '';
        var standard = rule.split_groups === '1' && type === rule.standard_value;
        if ((rule.preflight === '1' || rule.split_groups === '1') && !standard && type !== config.schoolValue && type !== config.disabilityValue) return 'blocked';
        if (rule.preflight === '1') {
            var fields = type === config.disabilityValue ? ['nbrpersohandicape','nbraccompa'] : ['nbrenfants','nbradultes'];
            var valid = fields.every(function(field){ return /^\d{1,6}$/.test(String($form.find('[name="'+field+'"]').first().val() || '').trim()); });
            if (!valid || integer($form, '[name="'+fields[0]+'"]') + integer($form, '[name="'+fields[1]+'"]') < 1 || (type === config.disabilityValue && integer($form, '[name="'+fields[0]+'"]') < 1)) return 'blocked';
        }
        if (rule.enabled !== '1') return '';
        var count;
        if ((type === config.schoolValue || standard) && rule.school === '1') count = integer($form, '.nbrenfants') + integer($form, '.nbradultes');
        else if (type === config.disabilityValue && rule.disability === '1') count = integer($form, '.nbrpersohandicape') + integer($form, '.nbraccompa');
        else return '';
        if (count >= Number(rule.minimum)) return '';
        return rule.preflight !== '1' && rule.processing === 'manual' && rule.allow_request === '1' ? 'manual' : 'blocked';
    }
    function translated(rule, key, lang) {
        var values = rule[key] || {};
        return String(values[lang] || values.fr || '').replace(/\{minimum\}/g, String(rule.minimum));
    }
    function minimumUi($form, row, status) {
        var $box = $form.find('.parcs-ht-minimum-message');
        var lang = String($form.closest('.parcs-ht-quote').data('htp-lang') || 'fr');
        if (status && !$box.length) {
            $box = $('<p class="parcs-ht-minimum-message" role="status" aria-live="polite"></p>');
            var $total = $form.find(status && String($form.find('[name="' + config.groupField + '"]').val()) === config.disabilityValue ? '.totalprixhandicape' : '.totalprixscolaire').first();
            var $anchor = $total.closest('.wpcf7-form-control-wrap');
            if (!$anchor.length) $anchor = $total;
            if ($anchor.length) $anchor.after($box);
            else $form.find('[name="' + config.groupField + '"]').first().after($box);
        }
        if ($box.length) {
            if (status) {
                var $target = $form.find('[name="' + config.groupField + '"]').first();
                var $totalWrap = $form.find(String($target.val()) === config.disabilityValue ? '.totalprixhandicape' : '.totalprixscolaire').first();
                var $wrap = $totalWrap.closest('.wpcf7-form-control-wrap');
                if (!$wrap.length) $wrap = $totalWrap;
                if ($wrap.length) $wrap.after($box);
                $box.text(translated(row.minimumRule, status === 'manual' ? 'manual' : 'blocked', lang)).show();
            } else $box.text('').hide();
        }
        $form.data('parcsHtMinimumBlocked', status === 'blocked');
        $form.find('input[type="submit"],button[type="submit"]').each(function () {
            var $button = $(this), input = this.tagName === 'INPUT';
            if (row && row.minimumRule && row.minimumRule.processing === 'manual') {
                if ($button.data('parcsHtOriginalLabel') === undefined) $button.data('parcsHtOriginalLabel', input ? $button.val() : $button.html());
                if (input) $button.val(translated(row.minimumRule, 'button', lang));
                else $button.text(translated(row.minimumRule, 'button', lang));
            } else if ($button.data('parcsHtOriginalLabel') !== undefined) {
                if (input) $button.val($button.data('parcsHtOriginalLabel'));
                else $button.html($button.data('parcsHtOriginalLabel'));
                $button.removeData('parcsHtOriginalLabel');
            }
            // Do not undo disabled states owned by CF7, consent or other plugins.
            if (status === 'blocked') $button.attr('data-htp-minimum-blocked','1');
            else $button.removeAttr('data-htp-minimum-blocked');
        });
    }
    function sync($form) {
        var row = currentSeason($form);
        var $group = $form.find('[name="' + config.groupField + '"]');
        $group.prop('disabled', !row);
        if (!row) { clearCalculated($form); minimumUi($form, null, ''); return; }
        var type = String($group.val() || '');
        var status = minimumStatus($form, row, type);
        minimumUi($form, row, status);
        if (status) {
            clearCalculated($form);
            set($form, '.nbradultgratuit,.nbradultpayant', '');
            setPdfFields($form, visitYear($form), null);
            return;
        }
        var standard = row.minimumRule && row.minimumRule.split_groups === '1' && type === row.minimumRule.standard_value;
        if (type === config.schoolValue || standard) { set($form, '.totalprixhandicape', ''); school($form, standard); }
        else if (type === config.disabilityValue) {
            set($form, '.nbradultgratuit', '0'); set($form, '.nbradultpayant', '0'); set($form, '.nbrprixenfants', ''); set($form, '.nbrprixadultes', ''); set($form, '.totalprixscolaire', ''); disability($form);
        } else { clearCalculated($form); currentSeason($form); }
    }
    function isQuoteForm($form) { return $form.closest('.parcs-ht-quote').length > 0 && $form.find('[name="' + config.visitField + '"]').length > 0 && $form.find('[name="' + config.groupField + '"]').length > 0 && $form.find('.nbrenfants,.nbradultes,.nbrpersohandicape,.nbraccompa').length > 0; }
    function init($form) { if (!$form.length || !isQuoteForm($form) || $form.data('parcsHtQuoteReady')) return; $form.data('parcsHtQuoteReady', true); $form.find('.nbradultgratuit,.nbradultpayant,.nbrprixenfants,.nbrprixadultes,.totalprixscolaire,.totalprixhandicape').prop('readonly', true); $form.on('input change', '.nbrenfants,.nbradultes', function () { sync($form); }); $form.on('input change', '.nbrpersohandicape,.nbraccompa', function () { sync($form); }); $form.on('change', '[name="' + config.visitField + '"],[name="' + config.groupField + '"]', function () { sync($form); }); $form[0].addEventListener('submit', function (event) { sync($form); if ($form.data('parcsHtMinimumBlocked')) { event.preventDefault(); event.stopImmediatePropagation(); $form.find('.parcs-ht-minimum-message').attr('tabindex','-1').trigger('focus'); } }, true); $form[0].addEventListener('reset', function () { window.setTimeout(function(){sync($form);},0); }); sync($form); }
    function scan() { $('.parcs-ht-quote .wpcf7 form, .parcs-ht-quote form.wpcf7-form').each(function () { init($(this)); }); }
    $(scan); document.addEventListener('wpcf7init', scan);
})(jQuery);
