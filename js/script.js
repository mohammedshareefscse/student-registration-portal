$(document).ready(function(){
  const dialog = $('dialog')[0];
  function openModal(title, content, button='Close'){
    $('#heading').text(title);
    $('#content').empty().append(content).hide().fadeIn(160);
    $('dialog button').text(button);
    dialog.showModal();
    dialog.scrollTop=0;
  }
  $('#help').on('click',()=>openModal('Registration help',
    'Use sample details. Fill every starred field, choose your course before your branch, then select the result type. Preview the application, accept the declaration and submit. Print or save the confirmation before leaving.'));
  $('#pdf').on('click',()=>{
    alert('Select Save as PDF in the print destination or PDF menu, then choose Save.');
    window.print();
  });
  $('.success i').hide().fadeIn(500);
  const form=$('#registration')[0];
  if(!form) return;
  const fields=$('.field');
  const messages={name:'Use letters, spaces, periods, apostrophes or hyphens.',mobile:'Enter 10 digits starting with 6–9.',alternate:'Enter 10 digits starting with 6–9.',pin:'Enter a six-digit PIN starting with 1–9.',email:'Enter a valid email address.',dob:'Enter a valid date up to today.',agree:'Accept the declaration to submit.'};

  function refresh(){
    const birth=$('#dob').val(), today=$('#dob').attr('max');
    $('#age').val(birth && birth<=today ? +today.slice(0,4)-Number(birth.split('-')[0])-Number(today.slice(5)<birth.slice(5)) : '');
    $('#count').text($('#comments').val().length+' / 500');
    const result=$('#result').val();
    $('#marks').attr('max',result==='CGPA'?10:100);
    $('#marksLabel label').text(result==='CGPA'?'CGPA':result?'Marks (%)':'Marks or CGPA');
    const branch=$('#branch').closest('.field');
    if($('#course').val()) branch.show(); else branch.hide();
    let total=0, valid=0, first=null;
    fields.each(function(){
      const field=$(this), input=field.find(':input')[0];
      const value=input.value.trim();
      let problem='';
      if(input.validity.valueMissing || (input.required && !value)) problem=input.name==='agree'?messages.agree:'This field is required.';
      else if(!input.validity.valid || (input.name==='email' && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(value)) ||
        (input.name==='marks' && value && !/^(?:\d+(?:\.\d+)?|\.\d+)$/.test(value)))
        problem=messages[input.name] || 'Enter a value between 0 and '+input.max+'.';
      if(input.required){total++; if(!problem) valid++;}
      if(problem && !first) first=input;
      if(field.hasClass('touched')){
        field.toggleClass('invalid',!!problem).find(':input').attr('aria-invalid',!!problem);
        field.find('.error').text(problem);
      }
    });
    const percent=Math.round(valid/total*100);
    $('progress').val(percent);
    $('output').text(percent+'%');
    return first;
  }
  $('#course').on('change',function(){
    const branch=$('#branch').empty().append(new Option('Select specialization',''));
    for(const item of courses[this.value]||[]) branch.append(new Option(item,item));
  });
  $(form).on('input change focusout',':input',function(){
    $(this).closest('.field').addClass('touched');
    refresh();
  });
  $('#reset').on('click',()=>{
    if(!confirm('Clear all fields?')) return;
    $(form).find(':input:not(button,[type=hidden])').each(function(){
      if(this.type==='checkbox'||this.type==='radio') this.checked=false;
      else this.value='';
    });
    fields.removeClass('touched invalid').find(':input').removeAttr('aria-invalid');
    $('.error').empty();
    $('[role=alert]').fadeOut();
    refresh();
  });
  $('#preview').on('click',()=>{
    const summary=$('<div>');
    $('fieldset').each(function(){
      const table=$('<table>').appendTo(summary);
      $('<caption>').text($(this).find('legend').text()).appendTo(table);
      $(this).find('.field').each(function(){
        const values=$(this).find(':input').filter(':not(:radio,:checkbox),:checked').map(function(){
          return this.value && this.type==='tel'?'+91 '+this.value:this.value;
        }).get();
        $('<tr>').append($('<th>').text(this.dataset.label),$('<td>').text(values.join(', ')||'Not provided')).appendTo(table);
      });
    });
    openModal('Preview Application',summary,'Edit');
  });
  $(form).on('submit',function(event){
    fields.addClass('touched');
    const first=refresh();
    if(first){
      event.preventDefault();
      $('html,body').stop().animate({scrollTop:$(first).offset().top-110},250);
      first.focus({preventScroll:true});
    }else $(form).find('.primary').prop('disabled',true);
  });
  $(window).on('pageshow',()=>$(form).find('.primary').prop('disabled',false));
  fields.has('.error:not(:empty)').addClass('invalid');
  refresh();
});
