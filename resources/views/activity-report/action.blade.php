<div class="btn-group btn-group-sm">

	@if($activityreport->status!='active' && ($activityreport->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access|approve-activity-report|review-activity-report|contribute-activity-report')))
		<a class="btn btn-info" type="button" href="{{ route('activity-report.show', Hashids::encode($activityreport->id)) }}" title="Open to view"><span aria-hidden="true"><i class="fa-solid fa-folder-open"></i></span></a>
	@endif


	@if($activityreport->status=='pending' && ($activityreport->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access')))
	    <a class="btn btn-warning" href="{{ route('activity-report.recall', Hashids::encode($activityreport->id)) }}" data-toggle="tooltip" data-placement="left" title="Recall Request" onclick="return confirm('Are you sure you want to recall this activity report?');"><i class="fas fa-undo"></i></a>
	@endif

	@if(($activityreport->status!='approved' && $activityreport->status!='disapproved') && ($activityreport->user_id==auth()->user()->id || auth()->user()->hasPermission('all-access')))
		<a class="btn btn-warning" type="button" href="{{ route('activity-report.edit', Hashids::encode($activityreport->id)) }}" title="Edit"><i class="fas fa-edit"></i></span></a>
	@endif

	<a class="btn btn-primary" type="button" href="{{ route('activity-report.pdf', Hashids::encode($activityreport->id)) }}" title="View PDF version" target="_blank"><span aria-hidden="true"><i class="fas fa-file-pdf"></i></span></a>

	@if(($activityreport->status=='active' && $activityreport->user_id==auth()->user()->id) || auth()->user()->hasPermission('all-access'))
		<a class="btn btn-danger" href="{{ route('activity-report.destroy', $activityreport) }}" data-toggle="tooltip" data-placement="left" title="Remove" onclick="event.preventDefault();if(confirm('Are you sure you want to remove this activityreport?')){document.getElementById('activityreport-delform-{{ $activityreport->id }}').submit();}"><i class="fas fa-trash"></i></a>
		<form id="activityreport-delform-{{ $activityreport->id }}" action="{{ route('activity-report.destroy', $activityreport) }}" method="POST" style="display: none;"><input type="hidden" name="_method" value="delete" />@csrf</form>
	@endif

</div>