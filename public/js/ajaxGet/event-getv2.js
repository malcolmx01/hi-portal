

function addElement (url,counter,element) {
  
  $.ajax({

    url: url,
    type:'GET',
    data:{counter:counter},
    dataType:'json',
    success:function(data) {
    
        $('#'+element).append(data)
     
    counter++;

        $("#counter").val(counter);
 
       },

  });

}


function addItemCategory (url,attributes) {
  let counter = attributes[0].value;
  $.ajax({

    url: url,
    type:'POST',
    data: attributes,
    dataType:'json',
    beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
    success:function(data) {
        $('#itemContainer').append(data)
     
        counter++;

        $("#counter").val(counter);
        mapTotalItems();
       },
    complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
  });

}

function editItemCategory (url,attributes) {
  let item_no = attributes[1].value;
  $.ajax({
    url: url,
    type:'POST',
    data: attributes,
    dataType:'json',
    beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
    success:function(data) {
    
        $("#container"+item_no).html("");
        $("#container"+item_no).html(data)
        mapTotalItems();
        
       },
    complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }

  });

}


function addComment(url, attributes)
{

  $.ajax({
    url: url,
    type: 'POST',
        data: attributes,
        beforeSend: function(){
          document.querySelector("#addCommentBtn").innerHTML='<i class="far fa-paper-plane"></i> Sending...';
          $("#addCommentBtn").prop("disabled", true);
        },
        success: function(data){
          $('.message').fadeIn().html(data.message);
          setTimeout(function() {
            $('.message').fadeOut("slow");
          }, 2000 );
          const ul = document.querySelector("#commentList");
          const newLi = document.createElement("li");
          const list = addList(data.comment, data.time) 
          newLi.innerHTML = list
          newLi.setAttribute("class","timeline-item bg-white rounded ml-3 p-4 shadow")
          ul.insertBefore(newLi, ul.firstChild);
        },
        complete: function(){
          window.setTimeout(function() {
            document.querySelector("#addCommentBtn").innerHTML='<i class="far fa-paper-plane"></i> Send Comment';
            $("#addCommentBtn").prop("disabled", false);
          }, 500)
        }
  });
}

function addList($comment, $time)
{
  const newList = '<div class="timeline-arrow"></div>'+
                    '<p class="mb-0"><i class="fas fa-comments"></i> Comment</p>'+
                    '<span class="small text-gray">by You</span>&nbsp;<small class="small text-gray float-right"><i class="far fa-clock"></i> '+ $time +'</small>'+
                    '<p class="mt-2">'+ $comment +'</p>';

  return newList;
}



function addItem (url,attributes) {
  let itemName = attributes[0].value;
  let counter = attributes[1].value;
  $.ajax({
    url: url,
    type:'POST',
    data: attributes,
    dataType:'json',
    beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
    success:function(data) {
        $('#'+itemName+'Container').append(data)
     
        counter++;

        $('#'+itemName+'Counter').val(counter);
       },
    complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
  });

}


function editItem (url,attributes) {
  let itemName = attributes[0].value;
  let item_no = attributes[2].value;
  $.ajax({
    url: url,
    type:'POST',
    data: attributes,
    dataType:'json',
    beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
    success:function(data) {
        $('#'+itemName+'Container'+item_no).html("");
        $('#'+itemName+'Container'+item_no).html(data)
        
       },
    complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }

  });

}


function addRow(url,attributes) {
  let itemName = attributes['itemName'];
  let counter = attributes['counter'];
  $.ajax({
    url: url,
    type:'POST',
    data: attributes,
    dataType:'json',
    beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
    success:function(data) {
        $('#'+itemName+'Container').append(data)
     
        counter++;

        $('#'+itemName+'Counter').val(counter);

        loadDateTimePicker();

       },
    complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
  });

}

function loadDateTimePicker()
{

  $('.budget').mask("#,##0.00", {
      translation: {
          '.': {
              pattern: /[.]/,
              fallback: '.'
          },
      },
      reverse: true
    });

    $('.timepicker').datetimepicker({
      format: 'LT'
    })

  $('.daterange').daterangepicker({
      autoUpdateInput: false,
      locale: {
          cancelLabel: 'Clear'
      }
  });

  $('.daterange').on('apply.daterangepicker', function(ev, picker) {
    $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
  });

  $('.daterange').on('cancel.daterangepicker', function(ev, picker) {
      $(this).val('');
  });


  $('.daterange1').daterangepicker({
      singleDatePicker: true,
      showDropdowns: true,
      autoUpdateInput: false,
      locale: {
          cancelLabel: 'Clear'
      }
    });

    $('.daterange1').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY'));
    });

    $('.daterange1').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });

    $('.budgetItems').change(function(){
      let budgetId = $(this).attr('id').split("_")[1];
      let unit_cost = $('#unitcost_'+budgetId).val() > 0 ? $('#unitcost_'+budgetId).val() : 0;
      let qty = $('#qty_'+budgetId).val() > 0 ? $('#qty_'+budgetId).val() : 0;
      let days = $('#days_'+budgetId).val() > 0 ? $('#days_'+budgetId).val() : 0;
      let total = parseFloat(unit_cost*qty*days);

      $('#total'+budgetId).val(total)

    });

}


