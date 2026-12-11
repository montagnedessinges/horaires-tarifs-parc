'use strict';
const fs = require('fs');
const path = require('path');
const assert = require('node:assert/strict');
const { JSDOM } = require('jsdom');
const jquery = require('jquery');
const root = process.env.PLUGIN_ROOT || path.join(__dirname,'..');
const read = name => fs.readFileSync(path.join(root,'assets',name),'utf8');

async function testQuoteGate() {
    const dom = new JSDOM('<section class="parcs-ht-quote" data-htp-lang="fr"><div class="parcs-ht-quote-form-wrap">' +
        '<div class="parcs-ht-quote-form"><div class="wpcf7"><form><input type="date" name="visite">' +
        '<input name="groupedevis" value="Groupe"><button type="submit">Générer</button></form></div></div></div></section>',
        { runScripts:'outside-only' });
    const w = dom.window;
    const $ = jquery(w);
    w.jQuery = $;
    w.ParcsHTQuoteGate = {
        ajaxUrl:'/wp-admin/admin-ajax.php',nonce:'demo',visitField:'visite',groupField:'groupedevis',
        closedEnabled:true,closedMessage:'Avertissement fermeture',closedContact:'',
        blockedMessage:'Le parc est fermé et nous n’accueillons pas de groupes à cette date.',
        unavailableEnabled:true,unavailableMessage:'Tarifs indisponibles',unavailableContact:''
    };
    const log=[];
    $.post=function(url,payload){
        log.push({url,payload});
        const d=$.Deferred();
        const date=payload.date;
        if(date==='2026-12-11')d.resolve({success:true,data:{allowed:false,closed:true,tariffs:true}});
        else if(date==='2026-12-12')d.resolve({success:true,data:{allowed:true,closed:true,tariffs:true}});
        else if(date==='2026-12-10')d.resolve({success:true,data:{allowed:true,closed:false,tariffs:true}});
        else d.resolve({success:true,data:{allowed:true,closed:true,tariffs:false}});
        return d.promise();
    };
    w.eval(read('quote-gate.js'));
    await new Promise(resolve=>$(resolve));
    const quote=$('.parcs-ht-quote');
    const input=$('.parcs-ht-quote-access-date');
    assert.equal(input.length,1,'date selector is present');
    assert(!quote.hasClass('parcs-ht-gate-open'),'form hidden until a date is selected');

    input.val('2026-12-11').trigger('change');
    assert(!quote.hasClass('parcs-ht-gate-open'),'closed and denied date must hide form');
    assert.equal($('.parcs-ht-quote-gate-message').attr('data-kind'),'blocked');
    assert.match($('.parcs-ht-quote-gate-message').text(),/n’accueillons pas de groupes/);

    input.val('2026-12-10').trigger('change');
    assert(quote.hasClass('parcs-ht-gate-open'),'open afternoon date must enable form');
    assert.equal($('.parcs-ht-quote-gate-message').text(),'','unnecessary warning is cleared');

    input.val('2026-12-12').trigger('change');
    assert(quote.hasClass('parcs-ht-gate-open'),'allowed closed date must enable form');
    assert.match($('.parcs-ht-quote-gate-message').text(),/Avertissement fermeture/);

    input.val('2027-01-01').trigger('change');
    assert(!quote.hasClass('parcs-ht-gate-open'),'unpublished tariffs must still prevent a quote');
    assert.match($('.parcs-ht-quote-gate-message').text(),/Tarifs indisponibles/);
    assert.equal(log.length,4,'one ajax check per selected date');
    w.close();
}

async function testMinimum() {
    const dom = new JSDOM('<section class="parcs-ht-quote" data-htp-lang="fr"><div class="wpcf7"><form><input type="date" name="visite" value="2026-09-01"><select name="groupedevis"><option value="Groupe">Groupe</option><option value="Handicap">Handicap</option></select><input name="nbrenfants" class="nbrenfants" value="16"><input name="nbradultes" class="nbradultes" value="3"><input class="nbradultgratuit"><input class="nbradultpayant"><input class="nbrprixenfants"><input class="nbrprixadultes"><input class="totalprixscolaire"><input class="nbrpersohandicape" value="5"><input class="nbraccompa" value="2"><input class="totalprixhandicape"><input type="submit" value="Recevoir mon devis"></form></div></section>',{runScripts:'outside-only'});
    const w=dom.window,$=jquery(w);w.jQuery=$;
    const rule={enabled:'0',minimum:20,school:'1',disability:'0',processing:'automatic',allow_request:'1',blocked:{fr:'Minimum {minimum}'},manual:{fr:'Demande sans montant'},button:{fr:'Transmettre ma demande'}};
    w.ParcsHTGroupQuotes={visitField:'visite',groupField:'groupedevis',schoolValue:'Groupe',disabilityValue:'Handicap',seasons:{'2026':{published:'1',child:7,adult:9.5,disability:6.5,companion:6.5,free_adult_children:10,free_adult_round_threshold:10,minimumRule:rule}}};
    w.eval(read('group-quotes.js')); await new Promise(resolve=>$(resolve));
    assert.notEqual($('.totalprixscolaire').val(),'','Existing small group is unrestricted');
    const sync=()=>$('.nbrenfants').trigger('input');
    const submit=()=>w.document.querySelector('form').dispatchEvent(new w.Event('submit',{bubbles:true,cancelable:true}));
    rule.enabled='1';sync();
    assert.equal($('.totalprixscolaire').val(),'');
    assert.equal($('.parcs-ht-minimum-message').text(),'Minimum 20');
    assert.equal(submit(),false,'Automatic submission is blocked');
    $('.nbrenfants').val('17');sync();
    assert.notEqual($('.totalprixscolaire').val(),'','20 participants unlocks calculation');
    assert.equal(submit(),true);
    $('.nbrenfants').val('16');rule.processing='manual';sync();
    assert.equal($('.totalprixscolaire').val(),'');
    assert.equal($('input[type=submit]').val(),'Transmettre ma demande');
    assert.equal(submit(),true);
    $('[name=groupedevis]').val('Handicap').trigger('change');
    assert.equal($('.totalprixhandicape').val(),'45,50 €','Disability exemption remains independent');
    rule.processing='automatic';rule.enabled='0';sync();
    assert.equal($('input[type=submit]').val(),'Recevoir mon devis');
    w.close();
}

async function testPreflight(english = false) {
    const dom = new JSDOM('<section class="parcs-ht-quote" data-htp-lang="fr"><div class="parcs-ht-quote-form-wrap"><div class="parcs-ht-quote-form"><div class="wpcf7"><form><input type="date" name="visite"><select name="groupedevis"><option value="Groupe">Groupe</option><option value="Groupe classique">Groupe classique</option><option value="Handicap">Handicap</option></select><input name="nbrenfants" class="nbrenfants"><input name="nbradultes" class="nbradultes"><input class="nbradultgratuit"><input class="nbradultpayant"><input class="nbrprixenfants"><input class="nbrprixadultes"><input class="totalprixscolaire"><input name="nbrpersohandicape" class="nbrpersohandicape"><input name="nbraccompa" class="nbraccompa"><input class="totalprixhandicape"><button type="submit">Envoyer</button></form></div></div></div></section>',{runScripts:'outside-only'});
    const w=dom.window,$=jquery(w);w.jQuery=$;
    if (english) {
        $('.parcs-ht-quote').attr('data-htp-lang','en');
        const options = $('[name=groupedevis] option');
        ['School / extracurricular group','Standard group','Group with people with disabilities'].forEach((label,i)=>{
            options.eq(i).text(label).val(label);
        });
    }
    const rule={enabled:'1',minimum:20,school:'1',disability:'0',processing:'manual',allow_request:'0',preflight:'1',split_groups:'1',standard_value:'Groupe classique',first_free_min:10,minimum_contact:'test@example.org',blocked:{fr:'Minimum {minimum}'},button:{fr:'Transmettre'}};
    const row={published:'1',child:7,adult:9.5,disability:6.5,companion:6.5,free_adult_children:10,free_adult_round_threshold:5,minimumRule:rule};
    w.ParcsHTGroupQuotes={visitField:'visite',groupField:'groupedevis',schoolValue:'Groupe',disabilityValue:'Handicap',seasons:{'2027':row,'2026':Object.assign({},row,{minimumRule:{enabled:'0'}})}};
    w.ParcsHTQuoteGate={ajaxUrl:'/ajax',nonce:'test',visitField:'visite',groupField:'groupedevis',blockedMessage:'Date fermée',unavailableEnabled:true,unavailableMessage:'Tarifs indisponibles'};
    $.post=function(url,payload){const d=$.Deferred();d.resolve({success:true,data:{allowed:payload.date!=='2027-12-01',closed:payload.date==='2027-12-01',tariffs:true}});return d.promise();};
    w.eval(read('group-quotes.js'));w.eval(read('quote-gate.js'));await new Promise(resolve=>$(resolve));
    const quote=$('.parcs-ht-quote'),date=$('.parcs-ht-quote-access-date'),kind=$('.parcs-ht-quote-preflight-type'),first=$('.parcs-ht-quote-preflight-first'),second=$('.parcs-ht-quote-preflight-second');
    const selectDate=v=>date.val(v).trigger('change'),selectType=v=>kind.val(v).trigger('change'),counts=(a,b)=>{first.val(a).trigger('input');second.val(b).trigger('input');};
    selectDate('2026-09-01');
    assert(quote.hasClass('parcs-ht-gate-open'),'Old season still opens directly');
    selectDate('2027-06-01');
    assert(!quote.hasClass('parcs-ht-gate-open'),'Opt-in season requires type and counts');
    selectType('school');counts('16','3');
    assert(!quote.hasClass('parcs-ht-gate-open'),'19 people are blocked');
    assert.equal($('.parcs-ht-quote-gate-message a').attr('href'),'mailto:test@example.org');
    counts('17','3');
    assert(quote.hasClass('parcs-ht-gate-open'));
    assert.equal($('[name=visite]').val(),'2027-06-01');
    assert.equal($('[name=groupedevis]').val(),'Groupe');
    assert.equal($('[name=nbrenfants]').val(),'17');
    assert.equal($('[name=nbradultes]').val(),'3');
    assert.equal($('.nbradultgratuit').val(),'2');
    selectType('standard');counts('15','20');
    assert(quote.hasClass('parcs-ht-gate-open'));
    assert.equal($('[name=groupedevis]').val(),'Groupe classique');
    assert.equal($('.nbradultgratuit').val(),'0');
    assert.equal($('.totalprixscolaire').val(),'295,00 €');
    $('[name=nbradultes]').val('3').trigger('input');
    assert(!quote.hasClass('parcs-ht-gate-open'),'Changing CF7 counts cannot bypass gate');
    selectType('disability');counts('5','2');
    assert(quote.hasClass('parcs-ht-gate-open'));
    assert.equal($('[name=groupedevis]').val(),'Handicap','Translated disability category must resolve to the configured value');
    assert.equal($('[name=nbrpersohandicape]').val(),'5');
    assert.equal($('[name=nbraccompa]').val(),'2');
    assert.equal($('.totalprixhandicape').val(),'45,50 €');
    selectDate('2027-12-01');
    assert(!quote.hasClass('parcs-ht-gate-open'),'Date policy still wins');
    selectDate('2026-09-01');
    assert(quote.hasClass('parcs-ht-gate-open'),'Old season still uses date only after switching');
    w.close();
}

async function testAdmin() {
    const dom = new JSDOM('<div data-htp-closed-quote-policy>' +
        '<label><input type="radio" name="allow_closed_group_quotes" value="1" checked>Oui</label>' +
        '<label><input type="radio" name="allow_closed_group_quotes" value="0">Non</label>' +
        '<h4 data-htp-closed-exception-title></h4><p data-htp-closed-exception-info></p>' +
        '<div data-htp-closed-quote-rows></div><button data-htp-add-closed-range>Ajouter</button>' +
        '<template data-htp-closed-quote-template><div data-htp-closed-range-row>' +
        '<input name="closed_date_exceptions[__INDEX__][start]" type="date">' +
        '<input name="closed_date_exceptions[__INDEX__][end]" type="date">' +
        '<button data-htp-remove-closed-range>Supprimer</button></div></template></div>',
        {runScripts:'outside-only'});
    const w=dom.window;
    w.eval(read('admin-quote-closures.js'));
    w.document.dispatchEvent(new w.Event('DOMContentLoaded'));
    assert.match(w.document.querySelector('[data-htp-closed-exception-title]').textContent,/sans devis/);
    const add=w.document.querySelector('[data-htp-add-closed-range]');
    add.click();
    add.click();
    const rows=w.document.querySelectorAll('[data-htp-closed-range-row]');
    assert.equal(rows.length,2);
    assert.notEqual(rows[0].querySelector('input').name,rows[1].querySelector('input').name,'unique indexes');
    w.document.querySelector('input[value="0"]').checked=true;
    w.document.querySelector('input[value="0"]').dispatchEvent(new w.Event('change'));
    assert.match(w.document.querySelector('[data-htp-closed-exception-title]').textContent,/autorisés/);
    rows[0].querySelector('button').click();
    assert.equal(w.document.querySelectorAll('[data-htp-closed-range-row]').length,1);
    w.close();
}


function testAdminSparseIndices() {
    const dom = new JSDOM('<div data-htp-closed-quote-policy>' +
        '<label><input type="radio" name="allow_closed_group_quotes" value="1" checked>Oui</label>' +
        '<h4 data-htp-closed-exception-title></h4><p data-htp-closed-exception-info></p>' +
        '<div data-htp-closed-quote-rows>' +
        '<div data-htp-closed-range-row><input name="closed_date_exceptions[0][start]" type="date"><button data-htp-remove-closed-range>Supprimer</button></div>' +
        '<div data-htp-closed-range-row><input name="closed_date_exceptions[2][start]" type="date"><button data-htp-remove-closed-range>Supprimer</button></div>' +
        '</div><button data-htp-add-closed-range>Ajouter</button>' +
        '<template data-htp-closed-quote-template><div data-htp-closed-range-row>' +
        '<input name="closed_date_exceptions[__INDEX__][start]" type="date">' +
        '<button data-htp-remove-closed-range>Supprimer</button></div></template></div>',
        { runScripts:'outside-only' });
    const w = dom.window;
    w.eval(read('admin-quote-closures.js'));
    w.document.dispatchEvent(new w.Event('DOMContentLoaded'));
    const button = w.document.querySelector('[data-htp-add-closed-range]');
    button.click();
    let rows = [...w.document.querySelectorAll('[data-htp-closed-range-row]')];
    assert.equal(rows[2].querySelector('input').name,'closed_date_exceptions[3][start]',
        'the next index must exceed existing sparse indexes');
    rows[1].querySelector('button').click();
    button.click();
    rows = [...w.document.querySelectorAll('[data-htp-closed-range-row]')];
    assert.equal(rows[2].querySelector('input').name,'closed_date_exceptions[4][start]',
        'a remove-then-add must not overwrite another interval');
    assert.equal(new Set(rows.map(row=>row.querySelector('input').name)).size, rows.length,
        'all submitted range names must be unique');
    w.close();
}

(async()=>{await testQuoteGate();await testMinimum();await testPreflight();await testPreflight(true);await testAdmin();testAdminSparseIndices();console.log('OK: sélection bloquée, autorisée, tarif indisponible et périodes administrables.');})()
.catch(error=>{console.error(error);process.exit(1)});

