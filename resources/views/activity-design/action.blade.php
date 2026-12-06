<div class="btn-group btn-group-sm">
	@if($activitydesign->status!='active' && ($activitydesign->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access|review-activity-design|approve-activity-design|approve-budget|contribute-activity-design')))
		<a class="btn btn-info" type="button" href="{{ route('activity-design.show', Hashids::encode($activitydesign->id)) }}" title="Open to view"><span aria-hidden="true"><i class="fa-solid fa-folder-open"></i></span></a>
	@endif

	@if($activitydesign->status=='pending' && ($activitydesign->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access')))
	    <a class="btn btn-warning" href="{{ route('activity-design.recall', Hashids::encode($activitydesign->id)) }}" data-toggle="tooltip" data-placement="left" title="Recall Request" onclick="return confirm('Are you sure you want to recall this activity design?');"><i class="fas fa-undo"></i></a>
	@endif

	@if(($activitydesign->status!='approved' && $activitydesign->status!='disapproved') && ($activitydesign->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access')))
		<a class="btn btn-warning" type="button" href="{{ route('activity-design.edit', Hashids::encode($activitydesign->id)) }}" title="Edit"><i class="fas fa-edit"></i></span></a>
	@endif

	<a class="btn btn-primary" href="{{ route('activity-design.pdf', Hashids::encode($activitydesign->id)) }}" data-toggle="tooltip" data-placement="left" title="View PDF version" target="_blank"><i class="fas fa-file-pdf"></i></a>

	@if(($activitydesign->status=='active' && $activitydesign->user_id==auth()->user()->id) || auth()->user()->hasPermission('all-access'))
		<a class="btn btn-danger" href="{{ route('activity-design.destroy', $activitydesign) }}" data-toggle="tooltip" data-placement="left" title="Remove" onclick="event.preventDefault();if(confirm('Are you sure you want to remove this activitydesign?')){document.getElementById('activitydesign-delform-{{ $activitydesign->id }}').submit();}"><i class="fas fa-trash"></i></a>
		<form id="activitydesign-delform-{{ $activitydesign->id }}" action="{{ route('activity-design.destroy', $activitydesign) }}" method="POST" style="display: none;"><input type="hidden" name="_method" value="delete" />@csrf</form>
	@endif

	@if($activitydesign->status=='approved' && ($activitydesign->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access')))
		<a class="btn btn-success createAR" type="button" href="{{ route('activity-report.create-report', Hashids::encode($activitydesign->id)) }}" title="Create Activity Report"><i class="fas fa-file-invoice"></i></span></a>
	@endif

</div>


<script type="text/javascript">

    $('.createAR').click(function(){
       $('.l-text').html('Creating Activity Report...');
       $('#loader').css("visibility", "visible");
     
      });

  </script>