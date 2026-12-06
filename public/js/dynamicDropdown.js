
function dropdown(route,id,element){
	 $.ajax({
      url: route,
      type:"GET",
      data: {id:id},
      dataType:"json",
      beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
      success:function(data) {
        $('select[id="'+ element +'"]').html("");
        $('select[id="'+ element +'"]').html(data);
     },
      error:function(data){
        $('select[id="'+ element +'"]').html("");
      },
     complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
});
}

function dropdownEdit(route,id,event,element){
   $.ajax({
      url: route,
      type:"GET",
      data: {id:id,event_id:event},
      dataType:"json",
      beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
      success:function(data) {
        $('select[id="'+ element +'"]').html("");
         $('select[id="'+ element +'"]').html(data);
      
     },
      error:function(data){
        $('select[id="'+ element +'"]').html("");
      },
     complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
});
}

