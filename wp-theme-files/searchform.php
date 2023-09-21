<form id="search-form" action="<?php echo esc_url(home_url()); ?>" method="get" class="ffv-search-form">
  <div class="input-group">
    <input type="text" 
        name="s" 
        class="form-control" 
        placeholder="<?php echo esc_html__('Search...', 'ffv'); ?>"
        aria-label="<?php echo esc_html__('Search', 'ffv'); ?>" />
    <button type="submit" class="btn-search-field">
      <svg class="search-field-icon">
        <use href="#icon-search" />
      </svg>
    </button>
  </div>
</form>