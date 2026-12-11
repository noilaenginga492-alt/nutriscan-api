<?php

namespace App\Http\Controllers;

use App\Models\MealHistory;
use Illuminate\Http\Request;

class MealHistoryController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->query('user_id');

        $query = MealHistory::query()->orderByDesc('meal_id');
        if ($userId) {
            $query->where('user_id', $userId);
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'meal_description' => ['required', 'string', 'max:255'],
        ]);

        $analysis = $this->analyzeMeal($validated['meal_description']);

        $record = MealHistory::create([
            'user_id' => $validated['user_id'],
            'meal_description' => $validated['meal_description'],
            'calories' => $analysis['calories'],
            'sugar' => $analysis['sugar'],
            'sodium' => $analysis['sodium'],
            'feedback' => $analysis['feedback'],
        ]);

        return response()->json([
            'message' => 'Meal analyzed and saved.',
            'data' => $record,
        ], 201);
    }

    private function analyzeMeal(string $description): array
    {
        $text = strtolower($description);

        $foods = [
            'rice' => [200, 0.5, 5],
            'chicken' => [240, 0.0, 180],
            'egg' => [75, 0.5, 70],
            'burger' => [540, 8.0, 950],
            'fries' => [365, 0.5, 250],
            'soda' => [150, 39.0, 45],
            'milk tea' => [320, 35.0, 90],
            'salad' => [120, 3.0, 140],
            'bread' => [140, 3.0, 230],
            'noodles' => [380, 4.0, 1100],
        ];

        $calories = 250;
        $sugar = 5.0;
        $sodium = 300;
        $matched = false;

        foreach ($foods as $keyword => [$cal, $sug, $sod]) {
            if (str_contains($text, $keyword)) {
                if (!$matched) {
                    $calories = 0;
                    $sugar = 0.0;
                    $sodium = 0;
                    $matched = true;
                }
                $calories += $cal;
                $sugar += $sug;
                $sodium += $sod;
            }
        }

        $sugar = round($sugar, 1);
        $suggestions = [];

        if ($sugar > 25) {
            $suggestions[] = 'High sugar detected—consider water or unsweetened drinks.';
        }
        if ($sodium > 800) {
            $suggestions[] = 'High sodium intake—balance your next meal with fresh vegetables.';
        }
        if ($calories > 600) {
            $suggestions[] = 'Calorie-dense meal—watch portion sizes for the rest of the day.';
        }
        if (empty($suggestions)) {
            $suggestions[] = 'Balanced meal choice! Keep maintaining moderate portions.';
        }

        return [
            'calories' => $calories,
            'sugar' => $sugar,
            'sodium' => $sodium,
            'feedback' => implode(' ', $suggestions),
        ];
    }
}