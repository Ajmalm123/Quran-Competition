<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendEmailJob;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Http\Requests\ApplicationRequest;
use Illuminate\Support\Facades\Validator;

class ApplicationController extends Controller
{
    public function store(ApplicationRequest $request)
    {
        // dd($request);
        try {
            $validatedData = $request->validated();
            // Handle the file uploads
            if ($request->hasFile('passport_size_photo')) {
                $passportPhotoPath = $request->file('passport_size_photo')->store('passport_photos', 'public');
                $validatedData['passport_size_photo'] = $passportPhotoPath;
            }
            if ($request->hasFile('birth_certificate')) {
                $birthCertificatePath = $request->file('birth_certificate')->store('birth_certificates', 'public');
                $validatedData['birth_certificate'] = $birthCertificatePath;
            }
            if ($request->hasFile('letter_of_recommendation')) {
                $recommendationPath = $request->file('letter_of_recommendation')->store('letter_of_recommendation', 'public');
                $validatedData['letter_of_recommendation'] = $recommendationPath;
            }

            $application = new Application($validatedData);
            $application->save();

            $dispatchData = [
                'page' => 'emails.application-recieved',
                'application' => $application,
                'subject' => 'Application Received',
                'message' => 'Thank you for your application. We have received it and will review it shortly.',
                'mailer' => 'smtp2'
            ];

            SendEmailJob::dispatch($dispatchData);

            return response()->json([
                'success' => true,
                'message' => 'Application created successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error("Error creating application: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your application. Please try again later.'
            ], 500);
        }
    }

    public function logAjaxError(Request $request)
    {
        $status = $request->input('status');
        $responseText = $request->input('responseText');
        $textStatus = $request->input('textStatus');
        $errorThrown = $request->input('errorThrown');

        Log::error('AJAX Error', [
            'status' => $status,
            'responseText' => $responseText,
            'textStatus' => $textStatus,
            'errorThrown' => $errorThrown,
            'request' => $request->all()
        ]);

        return response()->json(['success' => true]);
    }

    public function checkResult(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|string',
            'date_of_birth' => 'required|string',
        ]);

        $dobInput = trim($validated['date_of_birth']);
        $parsedDob = null;

        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d'] as $format) {
            try {
                $date = Carbon::createFromFormat($format, $dobInput);
                if ($date && $date->format($format) === $dobInput) {
                    $parsedDob = $date->format('Y-m-d');
                    break;
                }
            } catch (\Exception $e) {
                // Try next format
            }
        }

        if (!$parsedDob) {
            return back()
                ->withInput()
                ->withErrors(['date_of_birth' => 'Please enter a valid Date of Birth in DD/MM/YYYY format.']);
        }

        $candidate = Application::with('zone:id,name')
            ->where('application_id', trim($validated['application_id']))
            ->whereDate('date_of_birth', $parsedDob)
            ->first();

        if (!$candidate) {
            return back()
                ->withInput()
                ->with('status', 'No matching application found. Please verify your Application ID and Date of Birth.');
        }

        $candidate->zone_name = $candidate->zone?->name ?? '-';
        $candidate->date_of_birth = Carbon::parse($candidate->date_of_birth)->format('d/m/Y');
        $candidate->marks = $candidate->marks ?? 0;

        $threshold = 70;
        $eligible = in_array($candidate->admit_status, ['Move to Final', 'Completed'])
            || ((float) $candidate->marks >= $threshold);

        return view('result-show', compact('candidate', 'threshold', 'eligible'));
    }
}
