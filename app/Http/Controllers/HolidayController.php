<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class HolidayController extends Controller
{
    public function fetchAndFormatHolidays()
    {
        $client = new Client();
        $currentYear = date('Y');
        $yearsToFetch = 4;

        try {
            $formattedHolidays = [];

            // Loop through the last 4 years
            for ($i = 1; $i <= $yearsToFetch; $i++) {
                $year = $currentYear - $i;

                // Replace this URL with the appropriate API endpoint
                $url = 'https://dayoffapi.vercel.app/api?year=' . $year;

                $response = $client->get($url);
                $data = json_decode($response->getBody(), true);

                // Merge the holiday data for the current year into the result array
                $formattedHolidays = array_merge($formattedHolidays, $this->formatHolidays($data, $year));
            }

            // Convert data to JSON
            $json_data = json_encode($formattedHolidays, JSON_PRETTY_PRINT);

            // Write JSON data to a file
            $file_path = public_path("holidays_indonesia.json");
            file_put_contents($file_path, $json_data);

            // Provide a downloadable link
            return Response::download($file_path, "holidays_indonesia.json");

            return "JSON file created successfully at {$file_path}!";
        } catch (\Exception $e) {
            return "Error fetching or formatting holidays: " . $e->getMessage();
        }
    }

    private function formatHolidays($data, $year)
    {
        $formattedHolidays = [];

        foreach ($data as $holiday) {
            $date = date('Y-m-d', strtotime($holiday['tanggal']));
            $formattedHolidays[$date] = [
                'description' => ['Hari libur nasional'],
                'holiday' => true,
                'summary' => [$holiday['keterangan']],
                'year' => $year, // Add the year to the formatted data
            ];
        }

        return $formattedHolidays;
    }

    public function fetchIndonesianHolidays()
    {
        $apiKey = "AIzaSyD76gJ2dqFzy6gP32XJoD1BFvOVlQkrWq4";
        $calendarId = urlencode('en.indonesian#holiday@group.v.calendar.google.com');
        $timeMin = now()->startOfYear()->toRfc3339String();
        $timeMax = now()->endOfYear()->toRfc3339String();

        $url = "https://www.googleapis.com/calendar/v3/calendars/en.indonesian%23holiday@group.v.calendar.google.com/events?key=AIzaSyD76gJ2dqFzy6gP32XJoD1BFvOVlQkrWq4&timeMin={$timeMin}&timeMax={$timeMax}&singleEvents=true&orderBy=startTime";

        $response = Http::get($url);

        if ($response->successful()) {
            $data = $response->json();

            $formatted = [];

            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $event) {
                    if (isset($event['start']['date'])) {
                        $date = $event['start']['date'];
                        $formatted[$date] = [
                            'summary' => $event['summary'] ?? 'No Title',
                            'description' => $event['description'] ?? '',
                            'holiday' => true,
                        ];
                    }
                }
            }

            File::put(public_path('holidays_google.json'), json_encode($formatted, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            return response()->json(['success' => 'Holiday list saved successfully.']);
        }

        // Log error for debugging
        Log::error('Failed to fetch holidays', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);

        return response()->json(['error' => 'Failed to fetch holidays'], 500);
    }
}
