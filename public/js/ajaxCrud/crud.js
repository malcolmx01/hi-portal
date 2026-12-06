
function ajaxCreate(url, attributes, element)
{
  $.ajax({
    url: url,
    type: 'POST',
    data: attributes,
    beforeSend: function(){
        $('.l-text').html('Saving...');
        $('#loader').css("visibility", "visible");
      },
    success: function(data){
      $('#'+element).load(' #'+element);
      $('.message').fadeIn().html(data);
      setTimeout(function() {
        $('.message').fadeOut("slow");
      }, 2000 );
    },
    error: function(xhr, status, error){
                   
          let obj =  xhr.responseJSON.errors;
          let errorText = obj[Object.keys(obj)[0]][0];
      if(status=='error') {
        if(xhr.status==422){
          $('.message').fadeIn().html('<div class="alert alert-danger">'+errorText+'</div>');
        } else{
          $('.message').fadeIn().html('<div class="alert alert-danger">'+xhr.status + ': ' + xhr.statusText+'</div>');
        }
      }
      setTimeout(function() {
        $('.message').fadeOut("slow");
      }, 2000 );
    },
    complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
  });
}



function ajaxUpdate(url, attributes, element)
{
  $.ajax({
    url: url,
    type: 'PUT',
    data: attributes,
    beforeSend: function(){
        $('.l-text').html('Saving...');
        $('#loader').css("visibility", "visible");
      },
    success: function(data){
      $('#'+element).load(' #'+element);
      $('.message').fadeIn().html(data);
      setTimeout(function() {
        $('.message').fadeOut("slow");
      }, 2000 );
    },
    error: function(xhr, status, error){
                   
          let obj =  xhr.responseJSON.errors;
          let errorText = obj[Object.keys(obj)[0]][0];
      if(status=='error') {
        if(xhr.status==422){
          $('.message').fadeIn().html('<div class="alert alert-danger">'+errorText+'</div>');
        } else{
          $('.message').fadeIn().html('<div class="alert alert-danger">'+xhr.status + ': ' + xhr.statusText+'</div>');
        }
      }
      setTimeout(function() {
        $('.message').fadeOut("slow");
      }, 2000 );
    },
    complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
  });
}


function ajaxDelete(url,element) 
{
  $.ajax({
        url: url,
        type: 'DELETE',
        beforeSend:function(){
        $('#ok_button').text('Deleting...');
        },
        success: function(data){
          $('#'+element).load(' #'+element);
          $('#confirmModal').modal('hide');
          $('#ok_button').text('OK');
          $('.message').fadeIn().html(data);
           setTimeout(function(){
            $('.message').fadeOut("slow");
        }, 2000);
        },

      });
}





