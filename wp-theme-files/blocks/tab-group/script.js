document.querySelectorAll('.tab-group').forEach(function(tabGroup) {
  var firstTabPane = tabGroup.querySelector('.tab-pane');
  if (firstTabPane) {
      firstTabPane.classList.add('active', 'show');
  }
});