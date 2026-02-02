<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\SubSection;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SubSectionSeeder extends Seeder
{
    public function run(): void
    {
        /* ===================== Doctor ===================== */
        $doctor = Section::where('title->en', 'General Physician')->first();

        $doctorSubSections = [
            ['ar' => 'طب وجراحة عامة', 'en' => 'General Medicine & Surgery'],
            ['ar' => 'باطنة (أمراض داخلية)', 'en' => 'Internal Medicine'],
            ['ar' => 'أطفال', 'en' => 'Pediatrics'],
            ['ar' => 'نساء وتوليد', 'en' => 'Obstetrics & Gynecology'],
            ['ar' => 'عظام', 'en' => 'Orthopedics'],
            ['ar' => 'جراحة مخ وأعصاب', 'en' => 'Neurosurgery'],
            ['ar' => 'قلب وأوعية دموية', 'en' => 'Cardiology'],
            ['ar' => 'صدرية', 'en' => 'Pulmonology'],
            ['ar' => 'كلى', 'en' => 'Nephrology'],
            ['ar' => 'مخ وأعصاب (باطنة أعصاب)', 'en' => 'Neurology'],
            ['ar' => 'أنف وأذن وحنجرة', 'en' => 'ENT'],
            ['ar' => 'عيون', 'en' => 'Ophthalmology'],
            ['ar' => 'جلدية', 'en' => 'Dermatology'],
            ['ar' => 'نفسية وعصبية', 'en' => 'Psychiatry & Neurology'],
            ['ar' => 'أورام', 'en' => 'Oncology'],
            ['ar' => 'مسالك بولية', 'en' => 'Urology'],
            ['ar' => 'تخدير وعناية مركزة', 'en' => 'Anesthesia & ICU'],
            ['ar' => 'أشعة', 'en' => 'Radiology'],
            ['ar' => 'تحاليل / باثولوجي (معامل)', 'en' => 'Laboratory & Pathology'],
            ['ar' => 'طوارئ', 'en' => 'Emergency Medicine'],
            ['ar' => 'طب أسرة ومجتمع', 'en' => 'Family & Community Medicine'],
            ['ar' => 'جراحة تجميل', 'en' => 'Plastic Surgery'],
        ];

        foreach ($doctorSubSections as $sub) {
            SubSection::create([
                'section_id' => $doctor->id,
                'title' => [
                    'ar' => $sub['ar'],
                    'en' => $sub['en'],
                ],
                'is_active' => true,
            ]);
        }

        /* ===================== Dentist ===================== */
        $dentist = Section::where('title->en', 'Dentist')->first();

        $dentistSubSections = [
            ['ar' => 'علاج الجذور (حشو العصب)', 'en' => 'Endodontics'],
            ['ar' => 'تركيبات الأسنان (تيجان/جسور/طقم)', 'en' => 'Prosthodontics'],
            ['ar' => 'تقويم الأسنان', 'en' => 'Orthodontics'],
            ['ar' => 'جراحة الفم والوجه والفكين', 'en' => 'Oral & Maxillofacial Surgery'],
            ['ar' => 'علاج اللثة', 'en' => 'Periodontics'],
            ['ar' => 'طب أسنان الأطفال', 'en' => 'Pediatric Dentistry'],
            ['ar' => 'الحشوات وعلاج التسوس', 'en' => 'Restorative Dentistry'],
            ['ar' => 'تجميل الأسنان', 'en' => 'Cosmetic Dentistry'],
            ['ar' => 'الأشعة وتشخيص الفم', 'en' => 'Dental Radiology'],
            ['ar' => 'طب الفم', 'en' => 'Oral Medicine'],
        ];

        foreach ($dentistSubSections as $sub) {
            SubSection::create([
                'section_id' => $dentist->id,
                'title' => [
                    'ar' => $sub['ar'],
                    'en' => $sub['en'],
                ],
                'is_active' => true,
            ]);
        }

        /* ===================== Physiotherapy ===================== */
        $physio = Section::where('title->en', 'Physiotherapist')->first();

        $physioSubSections = [
            ['ar' => 'علاج طبيعي عظام', 'en' => 'Orthopedic Physiotherapy'],
            ['ar' => 'علاج طبيعي مخ وأعصاب', 'en' => 'Neurological Physiotherapy'],
            ['ar' => 'علاج طبيعي أطفال', 'en' => 'Pediatric Physiotherapy'],
            ['ar' => 'علاج طبيعي قلب وصدر', 'en' => 'Cardiopulmonary Physiotherapy'],
            ['ar' => 'علاج طبيعي رياضي', 'en' => 'Sports Physiotherapy'],
            ['ar' => 'علاج طبيعي نساء', 'en' => 'Women’s Health Physiotherapy'],
            ['ar' => 'علاج طبيعي كبار السن', 'en' => 'Geriatric Physiotherapy'],
            ['ar' => 'تأهيل إصابات العمود الفقري', 'en' => 'Spinal Rehabilitation'],
        ];

        foreach ($physioSubSections as $sub) {
            SubSection::create([
                'section_id' => $physio->id,
                'title' => [
                    'ar' => $sub['ar'],
                    'en' => $sub['en'],
                ],
                'is_active' => true,
            ]);
        }

        /* ===================== Nutrition ===================== */
        $nutrition = Section::where('title->en', 'Nutritionist')->first();

        $nutritionSubSections = [
            ['ar' => 'تغذية علاجية', 'en' => 'Therapeutic Nutrition'],
            ['ar' => 'سمنة وتغذية', 'en' => 'Obesity & Nutrition'],
            ['ar' => 'تغذية إكلينيكية', 'en' => 'Clinical Nutrition'],
            ['ar' => 'تغذية أطفال', 'en' => 'Pediatric Nutrition'],
            ['ar' => 'تغذية رياضية', 'en' => 'Sports Nutrition'],
            ['ar' => 'تغذية وقائية', 'en' => 'Preventive Nutrition'],
            ['ar' => 'تغذية المجتمع والصحة العامة', 'en' => 'Public Health Nutrition'],
        ];

        foreach ($nutritionSubSections as $sub) {
            SubSection::create([
                'section_id' => $nutrition->id,
                'title' => [
                    'ar' => $sub['ar'],
                    'en' => $sub['en'],
                ],
                'is_active' => true,
            ]);
        }
    }
}
