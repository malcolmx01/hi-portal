

function ajaxSelect(url,id,request) {
  var label = request.split("_").join(" ");
  if(Array.isArray(id)) {
    var url = url+id[0]+'/'+id[1]+'/'+id[2];
  } else {
    var url = url+id;
  };
  
  if(id) {
    $.ajax({
      url: url,
      type:"GET",
      dataType:"json",
      beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
      success:function(data) {
        $('select[id="'+ request +'"]').empty();
        $('select[id="'+ request +'"]').append('<option value="">Select '+ label +'</option>');
        $.each(data, function(key, value){
          if(request=='school') {
            $('select[id="'+ request +'"]').append('<option value="'+ value +'">' + key + '</option>');
          } else {
            $('select[id="'+ request +'"]').append('<option value="'+ key +'">' + value + '</option>');
          } 
        });
     },
     complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
    });
  } else {
      $('select[id="'+ request +'"]').empty();
      $('select[id="'+ request +'"]').append('<option value="">Select '+ label +'</option>');

      }
}

function ajaxSelectNames(url,id,request) {
  var label = request.split("_").join(" ");
  if(Array.isArray(id)) {
    var url = url+id[0]+'/'+id[1]+'/'+id[2];
  } else {
    var url = url+id;
  };
  
  if(id) {
    $.ajax({
      url: url,
      type:"GET",
      dataType:"json",
      beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
      success:function(data) {
        $('select[id="'+ request +'"]').empty();
        $('select[id="'+ request +'"]').append('<option value="">Select '+ label +'</option>');
        $.each(data, function(key, value){
          if(request=='school') {
            $('select[id="'+ request +'"]').append('<option value="'+ value + '_' + key +'">' + key + '</option>');
          } else {
            $('select[id="'+ request +'"]').append('<option value="'+ key + '_' + value +'">' + value + '</option>');
          } 
        });
     },
     complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
    });
  } else {
      $('select[id="'+ request +'"]').empty();
      $('select[id="'+ request +'"]').append('<option value="">Select '+ label +'</option>');

      }
}


function ajaxModal(url,input_data,form) {
      $.ajax({
      url: url,
      method:"POST",
      data: input_data,
      dataType:"json",
      success:function(data)
      {
        var html = '';
        if(data.errors)
        {
          html = '<div class="alert alert-danger">';
          for(var count = 0; count < data.errors.length; count++)
          {
            html += '<p>' + data.errors[count] + '</p>';
          }
          html += '</div>';
        }
        if(data.success)
        {
          html = '<div class="alert alert-success">' + data.success + '</div>';
          $(form)[0].reset();
        }
        $(form+'_result').html(html);
      }
    });
}
