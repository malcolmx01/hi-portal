function creditUnit(route, id) {
	$.ajax({
		url: route,
		type: 'GET',
		data: {id:id},
		dataType: 'json',
		success: function(data) {
			$('#credit_unit').attr({'max':data});
			$("#credit_unit").attr("placeholder", "Maximum credit unit is "+ data);
		},
	});
}

function addOnlinePlatform (url,counter) {
	
	$.ajax({

		url: url,
		type:'GET',
		data:{counter:counter},
		dataType:'json',
		success:function(data) {
    
      	$('#onlinePlatformContainer').append(data)
	   
		counter++;

      	$("#counter").val(counter);
 
       },



	});

}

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


function dropdownCategory(route,id,element){
   $.ajax({
      url: route,
      type:"GET",
      data: {id:id},
      dataType:"json",
      beforeSend: function(){
        $('#loader').css("visibility", "visible");
      },
      success:function(data) {
        $('select[id="positionCategory"]').html("");
        $('select[id="position"]').html("");
        $('select[id="gradeLevel"]').html("");
        $('select[id="subject"]').html("");
        $('select[id="position"]').html(data.positions);
        $('select[id="positionCategory"]').html(data.categories);
        $('select[id="gradeLevel"]').html(data.gradeLevels);
        $('select[id="subject"]').html(data.subjects);
        $("#all_category").prop("checked","checked");
        $("#all_position").prop("checked","checked");
        if(data.positionCat.includes(1)){
          $('#divGradeLevel').show();
          $('#divSubject').show();
          $("#all_grade_level").prop("checked","checked");
          $("#all_subject").prop("checked","checked");
        }else{
          $('#divGradeLevel').hide();
          $('#divSubject').hide();
          $('select[id="gradeLevel"]').html("");
          $('select[id="subject"]').html("");
        }
     },
      error:function(data){
        $('select[id="positionCategory"]').html("");
        $('select[id="position"]').html("");
        $("#all_position").prop("checked",false);
      },
     complete: function(){
      window.setTimeout(function() {
        $('#loader').css("visibility", "hidden");
      }, 500)
     }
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

function getBudgets(url,id) {
  
  $.ajax({
    url: url,
    type:'GET',
    data:{id:id},
    dataType:'json',
    success:function(data) {
      $("#ApprovedBudgetContainer").html("");
      $('#ApprovedBudgetContainer').html(data[0])
      $("#ApprovedTotalBudgetContainer").html("");
      $('#ApprovedTotalBudgetContainer').html(data[1])
      mapTotalItems();
 
    },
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
                    '<span class="small text-gray">by You</span>&nbsp;<span class="small text-gray"><i class="far fa-clock float-right"> '+ $time +'</i></span>'+
                    '<p class="mt-2">'+ $comment +'</p>';

  return newList;
}


function crlaFocal(url,id,access_level) {
  
  $.ajax({

    url: url,
    type:'GET',
    data:{id:id,access_level:access_level},
    dataType:'json',
    beforeSend: function(){
        $('#modalLoader').css("visibility", "visible");
      },
    success:function(data) {
    
      $("#warningDiv").html("");
      $('#warningDiv').html(data)
 
       },
    complete: function(){
      window.setTimeout(function() {
        $('#modalLoader').css("visibility", "hidden");
      }, 500)
     }



  });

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

}