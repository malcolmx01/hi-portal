function deleteAll(url,id,table) 
{
	$.ajax({
        url: url,
        type: 'GET',
        data: {id:id},

        success: function(data){
          table.ajax.reload(null, false);
          $('#message').fadeIn().html(data);
        setTimeout(function() {
          $('#message').fadeOut("slow");
        }, 2000 );
        },

      });
}


function store(url, attributes, element)
{
  $.ajax({
    url: url,
    type: 'POST',
        data: attributes,
        success: function(data){
          $('#'+element).load(' #'+element);
          $('#message').fadeIn().html(data);
          setTimeout(function() {
            $('#message').fadeOut("slow");
          }, 2000 );
        },
  });

}


function updateBtn(url, attributes, message, element)
{
  $.ajax({
    url: url,
    type: 'POST',
        data: attributes,
        success: function(data){
          $('#'+element).load(' #'+element);
          $('#'+message).fadeIn().html(data);
          setTimeout(function() {
            $('#'+message).fadeOut("slow");
          }, 2000 );
        },
  });

}