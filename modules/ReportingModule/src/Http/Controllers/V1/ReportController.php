<?php

namespace Appetiser\Reporting\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use Appetiser\PreSigned\Services\CanAttachMedia;
use Appetiser\Reporting\Actions\SubmitReport;
use Appetiser\Reporting\Http\Requests\ReportRequest;
use Appetiser\Reporting\Models\Report;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    use CanAttachMedia;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function __invoke(ReportRequest $request, SubmitReport $submitReport): JsonResponse
    {
        $report = $submitReport->execute(
            $request->input('report_type'),
            $request->input('report_id'),
            $request->input('reason_id'),
            $request->input('description'),
            $request->has('photos') ? $request->file('photos', []) : $request->file('attachments', [])
        );

        $this->attachRequestMediaByIdsTo($report, $request, Report::MEDIA_COLLECTION_ATTACHMENTS);

        return $this->respondWithEmptyData();
    }
}
