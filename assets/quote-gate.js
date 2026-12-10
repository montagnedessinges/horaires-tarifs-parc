(function ($) {
    'use strict';
    var config = window.ParcsHTQuoteGate || null;
    if (!config) return;
    var visitField = String(config.visitField || 'visite');
    function contactHtml(value) {
        value = String(value || '').trim();
        if (!value) return '';
        var href = value.indexOf('@') > 0 && value.indexOf('://') < 0 ? 'mailto:' + value : value;
        if (!/^(https?:\/\/|mailto:|tel:)/i.test(href)) return ' ' + $('<div>').text(value).html();
        return ' ' + $('<a>').attr('href', href).text(value).prop('outerHTML');
    }
    function fieldSelector(name) { return '[name="' + String(name).replace(/"/g, '\\"') + '"]'; }
    function labels(lang) {
        if (lang === 'de') return { title: 'Besuchsdatum', intro: 'Wählen Sie zuerst Ihr Besuchsdatum, um das vollständige Anfrageformular zu öffnen.' };
        if (lang === 'en') return { title: 'Visit date', intro: 'First choose your visit date to open the full quote form.' };
        return { title: 'Date de visite', intro: 'Choisissez d’abord votre date de visite pour accéder au formulaire complet de devis.' };
    }
    function init($quote) {
        if (!$quote.length || $quote.data('parcsHtGateReady')) return;
        var $wrap = $quote.find('.parcs-ht-quote-form-wrap').first();
        var $formBox = $wrap.find('.parcs-ht-quote-form').first();
        var $form = $formBox.find('.wpcf7 form, form.wpcf7-form').first();
        if (!$wrap.length || !$formBox.length || !$form.length) return;
        var $cf7Date = $form.find(fieldSelector(visitField)).first();
        if (!$cf7Date.length) return;
        $quote.data('parcsHtGateReady', true).addClass('parcs-ht-gate-active');
        var lang = String($quote.data('htp-lang') || 'fr');
        var text = labels(lang);
        var $gate = $('<div class="parcs-ht-quote-access" data-htp-quote-access></div>');
        $gate.append($('<div class="parcs-ht-quote-access-title"></div>').text(text.title));
        $gate.append($('<p class="parcs-ht-quote-access-intro"></p>').text(text.intro));
        var $input = $('<input class="parcs-ht-quote-access-date" type="date">');
        var $status = $('<div class="parcs-ht-quote-gate-message" role="status" aria-live="polite"></div>');
        $gate.append($input, $status);
        var quoteConfig = window.ParcsHTGroupQuotes || {};
        var groupField = String(config.groupField || 'groupedevis');
        var $cf7Group = $form.find(fieldSelector(groupField)).first();
        var terms = lang === 'en' ? {type:'Group type', school:'School / extracurricular group', standard:'Other organised group', disability:'Group with disabilities', children:'Children', adults:'Adults', people:'People with disabilities', companions:'Accompanying adults', choose:'Select group type', invalid:'Please enter valid participant numbers.', setup:'The group form is temporarily unavailable. Please contact the park.', under:'Group rates apply from {minimum} participants. For a smaller group, please email us.'} : lang === 'de' ? {type:'Gruppentyp', school:'Schulgruppe / außerschulische Gruppe', standard:'Andere organisierte Gruppe', disability:'Gruppe mit Behinderungen', children:'Kinder', adults:'Erwachsene', people:'Menschen mit Behinderungen', companions:'Begleitpersonen', choose:'Gruppentyp auswählen', invalid:'Bitte geben Sie gültige Teilnehmerzahlen ein.', setup:'Das Gruppenformular ist vorübergehend nicht verfügbar. Bitte kontaktieren Sie den Park.', under:'Gruppentarife gelten ab {minimum} Teilnehmenden. Kleinere Gruppen kontaktieren uns bitte per E-Mail.'} : {type:'Type de groupe', school:'Groupe scolaire / extrascolaire', standard:'Groupe classique', disability:'Groupe en situation de handicap', children:'Nombre d’enfants', adults:'Nombre d’adultes', people:'Personnes en situation de handicap', companions:'Nombre d’accompagnateurs', choose:'Sélectionnez votre type de groupe', invalid:'Veuillez renseigner des effectifs valides.', setup:'Le formulaire groupes est temporairement indisponible. Merci de contacter le parc.', under:'Les tarifs groupes sont applicables à partir de {minimum} participants. Pour un groupe de moins de {minimum} personnes, merci de nous contacter par e-mail.'};
        var $extra = $('<div class="parcs-ht-quote-preflight"></div>').hide();
        var $kind = $('<select class="parcs-ht-quote-preflight-type"></select>').attr('aria-label', terms.type);
        var $first = $('<input type="number" min="0" max="999999" step="1" class="parcs-ht-quote-preflight-first">');
        var $second = $('<input type="number" min="0" max="999999" step="1" class="parcs-ht-quote-preflight-second">');
        var $firstLabel = $('<span>').text(terms.children), $secondLabel = $('<span>').text(terms.adults);
        var $counts = $('<div class="parcs-ht-quote-preflight-counts"></div>').append($('<label>').append($firstLabel,$first),$('<label>').append($secondLabel,$second)).hide();
        $extra.append($('<label>').append($('<span>').text(terms.type),$kind),$counts);
        $status.before($extra);
        var activeRule = null, activeDate = '', activeData = null;
        function groupFields(kind) {
            return kind === 'disability' ? ['nbrpersohandicape','nbraccompa'] : ['nbrenfants','nbradultes'];
        }
        function cf7Value(kind) {
            return kind === 'disability' ? String(quoteConfig.disabilityValue || '') : kind === 'standard' ? String(activeRule.standard_value || '') : String(quoteConfig.schoolValue || '');
        }
        function ensureCanonicalOption(kind) {
            var value = cf7Value(kind);
            if (!$cf7Group.is('select') || !value) return false;
            var options = $cf7Group.find('option').toArray();
            if (options.some(function (option) { return option.value === value; })) return true;

            // Some translated CF7 select fields expose the English label as the option
            // value even when the pipe value is configured. Match the displayed label,
            // then restore the canonical value expected by conditions and server pricing.
            var aliases = {
                school: ['School / extracurricular group', 'School / extracurricular'],
                standard: ['Standard group', 'Other organised group'],
                disability: ['Group with people with disabilities', 'Group with disabilities']
            };
            var labels = aliases[kind] || [];
            var option = options.find(function (item) {
                var label = String(item.textContent || '').trim();
                return labels.indexOf(label) !== -1;
            });
            if (!option) return false;
            option.value = value;
            return true;
        }
        function ruleFor(date) {
            var year = String(date).slice(0,4);
            var row = quoteConfig.seasons && quoteConfig.seasons[year];
            return row && row.minimumRule && row.minimumRule.preflight === '1' ? row.minimumRule : null;
        }
        function preflightMessage(value, contact, kind) { closeForm(); message(value, contact, kind); }
        function evaluatePreflight() {
            if (!activeRule || !activeData) return;
            var kind = String($kind.val() || '');
            $counts.toggle(!!kind);
            $firstLabel.text(kind === 'disability' ? terms.people : terms.children);
            $secondLabel.text(kind === 'disability' ? terms.companions : terms.adults);
            if (!kind) { preflightMessage('', '', ''); return; }
            var fields = groupFields(kind), first = String($first.val() || '').trim(), second = String($second.val() || '').trim();
            if (!/^\d{1,6}$/.test(first) || !/^\d{1,6}$/.test(second) || Number(first)+Number(second)<1 || (kind==='disability' && Number(first)<1)) {
                preflightMessage(terms.invalid, '', 'minimum'); return;
            }
            var limited = activeRule.enabled === '1' && (kind === 'disability' ? activeRule.disability === '1' : activeRule.school === '1');
            if (limited && Number(first)+Number(second)<Number(activeRule.minimum)) {
                var messages = activeRule.blocked || {};
                var blocked = String(messages[lang] || messages.fr || terms.under);
                // The old default does not instruct users to email; always add the explicit email instruction.
                var emailInstruction = terms.under.replace(/\{minimum\}/g,String(activeRule.minimum));
                if (!blocked || blocked.indexOf('{minimum}') !== -1) blocked = blocked.replace(/\{minimum\}/g,String(activeRule.minimum));
                preflightMessage(blocked === emailInstruction ? blocked : blocked + ' ' + emailInstruction, activeRule.minimum_contact, 'minimum'); return;
            }
            var value = cf7Value(kind);
            var $a = $form.find(fieldSelector(fields[0])).first(), $b = $form.find(fieldSelector(fields[1])).first();
            var hasValue = ensureCanonicalOption(kind);
            if (!hasValue || !$a.length || !$b.length) { preflightMessage(terms.setup, activeRule.minimum_contact, 'error'); return; }
            syncing = true;
            $cf7Date.val(activeDate).trigger('change');
            $cf7Group.val(value).trigger('change');
            $a.val(first).trigger('input').trigger('change');
            $b.val(second).trigger('input').trigger('change');
            syncing = false;
            openForm(activeDate, activeData);
        }
        function showPreflight(date, data, rule) {
            var changed = activeRule !== rule;
            activeRule = rule; activeDate = date; activeData = data;
            if (changed) {
                $kind.empty().append($('<option>').val('').text(terms.choose));
                $kind.append($('<option>').val('school').text(rule.split_groups==='1'?terms.school:(lang==='fr'?'Groupe':lang==='de'?'Gruppe':'Group')));
                if (rule.split_groups==='1') $kind.append($('<option>').val('standard').text(terms.standard));
                $kind.append($('<option>').val('disability').text(terms.disability));
                $first.val(''); $second.val('');
            }
            $extra.show(); evaluatePreflight();
        }
        $kind.on('change', function(){ $first.val(''); $second.val(''); evaluatePreflight(); });
        $first.add($second).on('input change',evaluatePreflight);
        $form.on('input change', fieldSelector(groupField)+', [name="nbrenfants"], [name="nbradultes"], [name="nbrpersohandicape"], [name="nbraccompa"]', function(){
            if (syncing || !activeRule || !activeData) return;
            var value=String($cf7Group.val()||''), kind=value===cf7Value('disability')?'disability':value===cf7Value('school')?'school':activeRule.split_groups==='1'&&value===cf7Value('standard')?'standard':'';
            $kind.val(kind);
            var fields=groupFields(kind);
            $first.val($form.find(fieldSelector(fields[0])).first().val()||'');
            $second.val($form.find(fieldSelector(fields[1])).first().val()||'');
            evaluatePreflight();
        });
        $formBox.before($gate);
        var syncing = false;
        var requestId = 0, pendingRequest = null;
        function message(textValue, contact, kind) {
            if (!textValue) { $status.empty().hide(); return; }
            $status.attr('data-kind', kind || '').html($('<div>').text(textValue).html() + contactHtml(contact)).show();
        }
        function closeForm() { $quote.removeClass('parcs-ht-gate-open'); }
        function syncDate(date) {
            syncing = true;
            $cf7Date.val(date).trigger('change');
            syncing = false;
        }
        function openForm(date, data) {
            syncDate(date);
            $quote.addClass('parcs-ht-gate-open');
            if (data.closed && config.closedEnabled) message(config.closedMessage, config.closedContact, 'closed');
            else message('', '', '');
        }
        function check(date) {
            var currentRequest = ++requestId;
            if (pendingRequest && typeof pendingRequest.abort === 'function') pendingRequest.abort();
            pendingRequest = null;
            date = String(date || '');
            activeData = null;
            $extra.hide();
            syncDate(date);
            if (!/^20\d{2}-\d{2}-\d{2}$/.test(date)) { closeForm(); message('', '', ''); return; }
            closeForm();
            pendingRequest = $.post(config.ajaxUrl, { action: 'parcs_ht_quote_date_status', nonce: config.nonce, date: date })
                .done(function (response) {
                    if (currentRequest !== requestId) return;
                    var data = response && response.success ? response.data : null;
                    if (data && data.allowed === false) {
                        closeForm();
                        message(config.blockedMessage || 'Le parc est fermé et nous n’accueillons pas de groupes à cette date. Merci de choisir une autre date.', '', 'blocked');
                        return;
                    }
                    if (!data || !data.tariffs) {
                        closeForm();
                        message(config.unavailableEnabled ? config.unavailableMessage : '', config.unavailableContact, 'unavailable');
                        return;
                    }
                    var rule = ruleFor(date);
                    if (rule) showPreflight(date, data, rule);
                    else { activeRule = null; activeData = null; $extra.hide(); openForm(date, data); }
                })
                .fail(function () {
                    if (currentRequest !== requestId) return;
                    closeForm();
                    message(config.unavailableEnabled ? config.unavailableMessage : 'Impossible de vérifier cette date pour le moment.', config.unavailableContact, 'error');
                });
        }
        $input.on('change', function () { check($input.val()); });
        $cf7Date.on('change', function () {
            if (syncing) return;
            var date = String($cf7Date.val() || '');
            $input.val(date);
            check(date);
        });
        $form[0].addEventListener('reset', function(){ if (!activeRule) return; window.setTimeout(function(){ $kind.val(''); $first.val(''); $second.val(''); $input.val(''); check(''); },0); });
        if ($cf7Date.val()) $input.val($cf7Date.val());
        check($input.val());
    }
    function scan() { $('.parcs-ht-quote').each(function () { init($(this)); }); }
    $(scan);
    document.addEventListener('wpcf7init', scan);
})(jQuery);
