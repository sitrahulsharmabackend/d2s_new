// CMS FORM AJAX SAVE
            $(document).on('submit','#cms-form',function(e){
                e.preventDefault();

                let form = $(this);
                let url = form.attr('action');

                // CKEditor data update
                for (instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }

                let formData = form.serialize();

                $.ajax({

                    url : url,
                    type : "POST",
                    data : formData,

                    success:function(response){

                        toastr.success("Content saved successfully");

                    },

                    error:function(){

                        toastr.error("Something went wrong");

                    }

                });

            });