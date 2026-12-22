<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Exercise;
use App\Models\PtEnrollment;
use App\Models\User;
use App\Models\WorkoutTemplate;
use App\Models\WorkoutTemplateExercise;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tài khoản Admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Tài khoản PT (Personal Trainer)
        $pt = User::create([
            'name' => 'HLV Nam Pham',
            'email' => 'pt@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'pt',
            'bio' => 'Chuyên gia Calisthenics & Bodyweight Training 3 năm kinh nghiệm',
            'is_active' => true,
        ]);

        // 3. Tài khoản User thường
        $student = User::create([
            'name' => 'Học viên Test',
            'email' => 'user@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // 4. Các nhóm cơ mặc định
        $categoryData = [
            ['name' => 'Push (Đẩy)', 'slug' => 'push', 'description' => 'Cơ Ngực, Vai, Tay sau'],
            ['name' => 'Pull (Kéo)', 'slug' => 'pull', 'description' => 'Cơ Lưng, Cẳng tay, Tay trước'],
            ['name' => 'Legs (Chân)', 'slug' => 'legs', 'description' => 'Cơ Đùi, Mông, Bắp chân'],
            ['name' => 'Core (Bụng)', 'slug' => 'core', 'description' => 'Cơ Bụng và Lưng dưới'],
        ];

        $categories = [];
        foreach ($categoryData as $cat) {
            $categories[$cat['slug']] = Category::create($cat);
        }

        // 5. Bài tập mẫu đủ Push / Pull / Legs / Core
        $exerciseRows = [
            [
                'category_id' => $categories['push']->id,
                'created_by' => $pt->id,
                'name' => 'Push-up',
                'target_muscles' => 'Ngực, Vai trước, Tay sau',
                'difficulty' => 'beginner',
                'measurement_type' => 'reps',
                'default_sets' => 3,
                'default_reps' => 10,
                'default_duration_sec' => null,
                'default_rest_sec' => 60,
                'description' => 'Giữ thẳng lưng và gồng core. Khởi động cổ tay trước khi tập. Regression: Incline Push-up. Progression: Diamond Push-up.',
                'status' => 'approved',
                'is_active' => true,
            ],
            [
                'category_id' => $categories['push']->id,
                'created_by' => $pt->id,
                'name' => 'Dip (Xà kép)',
                'target_muscles' => 'Ngực dưới, Vai trước, Tay sau',
                'difficulty' => 'intermediate',
                'measurement_type' => 'reps',
                'default_sets' => 3,
                'default_reps' => 8,
                'default_duration_sec' => null,
                'default_rest_sec' => 90,
                'description' => 'Hạ vai vừa đủ (không quá sâu nếu đau vai). Khởi động kỹ khớp vai. Regression: Negative Dip.',
                'status' => 'approved',
                'is_active' => true,
            ],
            [
                'category_id' => $categories['pull']->id,
                'created_by' => $pt->id,
                'name' => 'Australian Pull-up (Body Row)',
                'target_muscles' => 'Lưng giữa, Xô, Tay trước',
                'difficulty' => 'beginner',
                'measurement_type' => 'reps',
                'default_sets' => 3,
                'default_reps' => 10,
                'default_duration_sec' => null,
                'default_rest_sec' => 60,
                'description' => 'Giữ thân thẳng, kéo ngực chạm xà. Regression: nâng góc thân cao hơn. Progression: chân kê cao.',
                'status' => 'approved',
                'is_active' => true,
            ],
            [
                'category_id' => $categories['pull']->id,
                'created_by' => $pt->id,
                'name' => 'Pull-up',
                'target_muscles' => 'Xô, Lưng trên, Tay trước',
                'difficulty' => 'intermediate',
                'measurement_type' => 'reps',
                'default_sets' => 4,
                'default_reps' => 6,
                'default_duration_sec' => null,
                'default_rest_sec' => 120,
                'description' => 'Kéo có kiểm soát, không vung người. Nghỉ đủ 90–120s để phục hồi cẳng tay và vai. Regression: Band-assisted Pull-up.',
                'status' => 'approved',
                'is_active' => true,
            ],
            [
                'category_id' => $categories['legs']->id,
                'created_by' => $pt->id,
                'name' => 'Bodyweight Squat',
                'target_muscles' => 'Đùi trước, Mông',
                'difficulty' => 'beginner',
                'measurement_type' => 'reps',
                'default_sets' => 3,
                'default_reps' => 15,
                'default_duration_sec' => null,
                'default_rest_sec' => 60,
                'description' => 'Đẩy gối theo hướng mũi chân, giữ lưng trung tính. Progression: Bulgarian Split Squat.',
                'status' => 'approved',
                'is_active' => true,
            ],
            [
                'category_id' => $categories['legs']->id,
                'created_by' => $pt->id,
                'name' => 'Bulgarian Split Squat',
                'target_muscles' => 'Đùi trước, Mông, Thăng bằng',
                'difficulty' => 'intermediate',
                'measurement_type' => 'reps',
                'default_sets' => 3,
                'default_reps' => 10,
                'default_duration_sec' => null,
                'default_rest_sec' => 90,
                'description' => 'Mỗi chân thực hiện đủ reps, kiểm soát đầu gối không sập vào trong. Regression: Reverse Lunge.',
                'status' => 'approved',
                'is_active' => true,
            ],
            [
                'category_id' => $categories['core']->id,
                'created_by' => $pt->id,
                'name' => 'Plank',
                'target_muscles' => 'Cơ bụng sâu, Lưng dưới, Vai',
                'difficulty' => 'beginner',
                'measurement_type' => 'duration',
                'default_sets' => 3,
                'default_reps' => null,
                'default_duration_sec' => 45,
                'default_rest_sec' => 45,
                'description' => 'Siết mông và bụng, không võng lưng dưới. Regression: Knee Plank. Progression: Hollow Body Hold.',
                'status' => 'approved',
                'is_active' => true,
            ],
            [
                'category_id' => $categories['core']->id,
                'created_by' => $pt->id,
                'name' => 'Hollow Body Hold',
                'target_muscles' => 'Toàn bộ Core, Cơ gập hông',
                'difficulty' => 'intermediate',
                'measurement_type' => 'duration',
                'default_sets' => 3,
                'default_reps' => null,
                'default_duration_sec' => 30,
                'default_rest_sec' => 60,
                'description' => 'Ép sát lưng dưới xuống sàn. Regression: co một hoặc hai gối về ngực.',
                'status' => 'approved',
                'is_active' => true,
            ],
        ];

        $exercises = [];
        foreach ($exerciseRows as $row) {
            $exercises[$row['name']] = Exercise::create($row);
        }

        // 6. Active PT Enrollment để demo luồng PT & giáo án private
        PtEnrollment::create([
            'student_id' => $student->id,
            'pt_id' => $pt->id,
            'status' => 'active',
            'note' => 'Mục tiêu: Tăng sức mạnh nền tảng và hoàn thành 10 Pull-up sạch form.',
            'started_at' => now()->subDays(10),
        ]);

        // 7. Giáo án mẫu (Public - Beginner)
        $beginnerPlan = WorkoutTemplate::create([
            'created_by' => $pt->id,
            'title' => 'Nền tảng Calisthenics Full Body (Beginner)',
            'goal' => 'Xây dựng sức mạnh nền tảng và làm quen form cơ bản',
            'description' => 'Khởi động cổ tay, vai và hông 5–8 phút trước khi tập. Nghỉ tối thiểu 48h giữa các buổi.',
            'level' => 'beginner',
            'estimated_minutes' => 35,
            'visibility' => 'public',
            'is_active' => true,
        ]);

        $this->attachTemplateExercises($beginnerPlan, [
            ['exercise' => $exercises['Push-up'], 'sets' => 3, 'reps' => 10, 'duration_sec' => null, 'rest_sec' => 60, 'notes' => 'Regression: Incline Push-up. Khởi động kỹ cổ tay.'],
            ['exercise' => $exercises['Australian Pull-up (Body Row)'], 'sets' => 3, 'reps' => 10, 'duration_sec' => null, 'rest_sec' => 60, 'notes' => 'Giữ vai hạ thấp, tránh rụt cổ.'],
            ['exercise' => $exercises['Bodyweight Squat'], 'sets' => 3, 'reps' => 15, 'duration_sec' => null, 'rest_sec' => 60, 'notes' => 'Hạ chậm 2 giây, đẩy gối mở tự nhiên.'],
            ['exercise' => $exercises['Plank'], 'sets' => 3, 'reps' => null, 'duration_sec' => 45, 'rest_sec' => 45, 'notes' => 'Không võng lưng dưới; giảm về Knee Plank nếu mỏi.'],
        ]);

        // 8. Giáo án mẫu (Public - Intermediate)
        $intermediatePlan = WorkoutTemplate::create([
            'created_by' => $pt->id,
            'title' => 'Upper & Lower Strength (Intermediate)',
            'goal' => 'Phát triển sức mạnh đẩy/kéo và kiểm soát core',
            'description' => 'Khởi động khớp vai và khuỷu tay 8 phút. Nếu thấy đau khớp, giảm về biến thể regression.',
            'level' => 'intermediate',
            'estimated_minutes' => 50,
            'visibility' => 'public',
            'is_active' => true,
        ]);

        $this->attachTemplateExercises($intermediatePlan, [
            ['exercise' => $exercises['Pull-up'], 'sets' => 4, 'reps' => 6, 'duration_sec' => null, 'rest_sec' => 120, 'notes' => 'Regression: Band-assisted Pull-up. Nghỉ đủ 90–120s.'],
            ['exercise' => $exercises['Dip (Xà kép)'], 'sets' => 3, 'reps' => 8, 'duration_sec' => null, 'rest_sec' => 90, 'notes' => 'Không hạ quá sâu nếu căng khớp vai.'],
            ['exercise' => $exercises['Bulgarian Split Squat'], 'sets' => 3, 'reps' => 10, 'duration_sec' => null, 'rest_sec' => 90, 'notes' => '10 reps/chân. Regression: Reverse Lunge.'],
            ['exercise' => $exercises['Hollow Body Hold'], 'sets' => 3, 'reps' => null, 'duration_sec' => 30, 'rest_sec' => 60, 'notes' => 'Ép sát lưng dưới xuống sàn.'],
        ]);

        // 9. Giáo án Private gán riêng cho học viên Test
        $privatePlan = WorkoutTemplate::create([
            'created_by' => $pt->id,
            'title' => 'Lộ trình Pull-up 1-1 (Private)',
            'goal' => 'Tăng số reps Pull-up sạch form cho Học viên Test',
            'description' => 'Giáo án riêng theo dõi sát tần suất nghỉ và an toàn khớp vai.',
            'level' => 'intermediate',
            'estimated_minutes' => 40,
            'visibility' => 'private',
            'is_active' => true,
        ]);

        $this->attachTemplateExercises($privatePlan, [
            ['exercise' => $exercises['Pull-up'], 'sets' => 4, 'reps' => 5, 'duration_sec' => null, 'rest_sec' => 120, 'notes' => 'Dừng set trước khi fail kỹ thuật 1 rep.'],
            ['exercise' => $exercises['Australian Pull-up (Body Row)'], 'sets' => 3, 'reps' => 12, 'duration_sec' => null, 'rest_sec' => 75, 'notes' => 'Progression: kê chân lên ghế thấp.'],
            ['exercise' => $exercises['Hollow Body Hold'], 'sets' => 3, 'reps' => null, 'duration_sec' => 30, 'rest_sec' => 60, 'notes' => 'Tập trung kiểm soát core giống lúc treo xà.'],
        ]);

        $privatePlan->assignedUsers()->sync([$student->id]);
    }

    private function attachTemplateExercises(WorkoutTemplate $template, array $items): void
    {
        foreach ($items as $index => $item) {
            WorkoutTemplateExercise::create([
                'workout_template_id' => $template->id,
                'exercise_id' => $item['exercise']->id,
                'order_index' => $index + 1,
                'sets' => $item['sets'],
                'reps' => $item['reps'],
                'duration_sec' => $item['duration_sec'],
                'rest_sec' => $item['rest_sec'],
                'notes' => $item['notes'],
            ]);
        }
    }
}
