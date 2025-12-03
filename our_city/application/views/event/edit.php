<div class="modal-dialog modal-lg" role="document">
     <style>
.chosen-container {
		font-size: rem(16);

		// Remove borders and box-shadows
		.chosen-single,
		.chosen-drop {
			border: none;
			border-radius: 0;
			box-shadow: none;
		}
	}

	// Reset active styles
	.chosen-container-active {

		// Remove borders and box-shadows
		&.chosen-with-drop .chosen-single,
		.chosen-choices {
			border: none;
			border-radius: 0;
			box-shadow: none;		
		}

		.chosen-results {

			// Remove gradient and set the highlight color
			.highlighted {
				background: $color-blue;
			}
		}
	}
}
    </style>
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Project</h5>
      <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
    <form class="form-bookmark" id="edit-event-form">
                  <div class="row g-2">
                    <div class="mt-0 col-md-12">
                      <p id="error"></p>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                       <label for="foo_select" >Category</label><br>
            		<select id="foo_select" class="dropdown" name="category_id[]"  form="foo_form" multiple data-placeholder="Click to select an option...">
            		  <option value="">Select</option>
                                    <?php foreach($categories as $category){ ?>
                                    <option value="<?= $category['id']; ?>" <?= ($data['category_id'] == $category['id']) ? "selected" : ""; ?>><?= $category['name']; ?></option>
                                    <?php } ?>
                                  </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Language</label>
                      <select name="language_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($languages as $language){ ?>
                        <option value="<?= $language['id']; ?>" <?= ($data['language_id'] == $language['id']) ? "selected" : ""; ?>><?= $language['name']; ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">City</label>
                      <select name="city_id" class="form-control">
                        <option value="">Select</option>
                        <?php foreach($cities as $city){ ?>
                        <option value="<?= $city['id']; ?>" <?= ($data['city_id'] == $city['id']) ? "selected" : ""; ?>><?= $city['name']; ?></option>
                        <?php } ?>
                      </select>
                     
                    </div>
                    <div class="mb-3 mt-0 col-md-6">
                      <label for="bm-title">Title</label>
                      <input class="form-control" name="title" type="text" required="" value="<?= $data['title']; ?>">
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Image</label>
                      <input class="form-control" name="media" type="file" value="<?= $data['media'] ?>">
                      <?php if(!empty($data['media'])) { ?>
                          <img src="<?= base_url('assets/uploads/'.$data['media'].'');?>" alt="<?= $data['media']; ?>" height="50">
                      <?php } ?> 
                    </div>
                    <div class="mb-3 mt-0 col-md-12">
                      <label for="bm-title">Description</label>
                      <textarea class="form-control" name="description"><?= $data['description']; ?></textarea>
                    </div>
                  </div>
                  <input class="form-control" name="id" type="hidden" value="<?= $data['id']; ?>">
                  <button class="btn btn-secondary" type="submit">Save</button>
                  <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                </form>
    </div>
  </div>
  
</div>

 
<script>
window.WDS_Chosen_Multiple_Dropdown = {};
( function( window, $, that ) {

	// Constructor.
	that.init = function() {
		that.cache();

		if ( that.meetsRequirements ) {
			that.bindEvents();
		}
	};

	// Cache all the things.
	that.cache = function() {
		that.$c = {
			window: $(window),
			theDropdown: $( '.dropdown' ),
		};
	};

	// Combine all events.
	that.bindEvents = function() {
		that.$c.window.on( 'load', that.applyChosen );
	};

	// Do we meet the requirements?
	that.meetsRequirements = function() {
		return that.$c.theDropdown.length;
	};

	// Apply the Chosen.js library to a dropdown.
	// https://harvesthq.github.io/chosen/options.html
	that.applyChosen = function() {
		that.$c.theDropdown.chosen({
			inherit_select_classes: true,
			width: '300px',
		});
	};

	// Engage!
	$( that.init );

})( window, jQuery, window.WDS_Chosen_Multiple_Dropdown );

  $("#edit-event-form").submit(function(e){
  e.preventDefault();
  $.ajax({
      url: "<?php echo base_url('events/updateEvent'); ?>",
      method: "POST",
      data:  new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      success:function(res){
        $('#editEventModal').modal('toggle'); 
        $('#tb').html(res);
      }
  });
});
</script>