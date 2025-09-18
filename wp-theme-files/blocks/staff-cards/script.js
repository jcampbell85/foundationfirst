$('#staff-modal').on('show.bs.modal', function(event){
  var member = $(event.relatedTarget);
  var modal = $(this);
  emptyModal(modal);

  var emailIcon = '<svg class="staff-card_email-icon"><use href="#icon-email" /></svg>';

  memberTitle = '';
  if(member.data('staff_title') !== ''){
    memberTitle = '<span class="staff-card_title">';
    memberTitle += member.data('staff_title');
    memberTitle += '</span>';
  }

  modal.find('#staff-modal-image').attr('src', member.data('staff_image'));
  modal.find('#staff-modal-email').html(emailIcon);
  modal.find('#staff-modal-email').attr('href', 'mailto:' + member.data('staff_email'));
  modal.find('#staff-modal-name').html(member.data('staff_name') + memberTitle);
  //modal.find('#staff-modal-name').html(memberTitle);
  modal.find('#staff-modal-position').text(member.data('staff_position'));
  modal.find('#staff-modal-bio').html(member.data('staff_bio'));
});

function emptyModal(modal){
  modal.find('#staff-modal-image').attr('src', '');
  modal.find('#staff-modal-email').html('');
  modal.find('#staff-modal-email').attr('href', '');
  modal.find('#staff-modal-name').text('');
  modal.find('#staff-modal-title').text('');
  modal.find('#staff-modal-position').text('');
  modal.find('#staff-modal-bio').html('');
}