<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder; // لتشغيل Seeder من Laravel
use Illuminate\Support\Facades\DB; // لإدخال البيانات مباشرة بكفاءة

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        // ملف البيانات الموجود في مشروع Python المجاور لمشروع Laravel
        $filePath = dirname(base_path())
            . DIRECTORY_SEPARATOR . 'customer-churn-ml'
            . DIRECTORY_SEPARATOR . 'data'
            . DIRECTORY_SEPARATOR . 'WA_Fn-UseC_-Telco-Customer-Churn.csv';

        if (! file_exists($filePath)) {
            throw new \RuntimeException("Dataset file not found: {$filePath}");
        }

        $file = fopen($filePath, 'r');

        if ($file === false) {
            throw new \RuntimeException('Unable to open dataset file.');
        }

        // قراءة أسماء الأعمدة من أول سطر
        $headers = fgetcsv($file, 0, ',', '"', '');

        if ($headers === false) {
            fclose($file);
            throw new \RuntimeException('Dataset is empty.');
        }

        // إزالة BOM إن وجد في بداية ملف CSV
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $rows = [];
        $now = now();

        while (($values = fgetcsv($file, 0, ',', '"', '')) !== false) {
            if (count($headers) !== count($values)) {
                continue;
            }

            $row = array_combine($headers, $values);

            // تحويل Yes / No إلى Boolean
            $toBool = static fn ($value): bool => trim((string) $value) === 'Yes';

            $rows[] = [
                'customer_id' => trim($row['customerID']),
                'gender' => trim($row['gender']),
                'senior_citizen' => (bool) (int) $row['SeniorCitizen'],
                'partner' => $toBool($row['Partner']),
                'dependents' => $toBool($row['Dependents']),
                'tenure' => (int) $row['tenure'],
                'phone_service' => $toBool($row['PhoneService']),
                'multiple_lines' => trim($row['MultipleLines']),
                'internet_service' => trim($row['InternetService']),
                'online_security' => trim($row['OnlineSecurity']),
                'online_backup' => trim($row['OnlineBackup']),
                'device_protection' => trim($row['DeviceProtection']),
                'tech_support' => trim($row['TechSupport']),
                'streaming_tv' => trim($row['StreamingTV']),
                'streaming_movies' => trim($row['StreamingMovies']),
                'contract' => trim($row['Contract']),
                'paperless_billing' => $toBool($row['PaperlessBilling']),
                'payment_method' => trim($row['PaymentMethod']),
                'monthly_charges' => (float) $row['MonthlyCharges'],
                // بعض العملاء الجدد لديهم TotalCharges فارغة
                'total_charges' => trim($row['TotalCharges']) === ''
                    ? 0
                    : (float) $row['TotalCharges'],
                'actual_churn' => $toBool($row['Churn']),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            // إدخال البيانات كل 500 عميل لتقليل استهلاك الذاكرة
            if (count($rows) >= 500) {
                DB::table('customers')->upsert(
                    $rows,
                    ['customer_id'],
                    array_diff(array_keys($rows[0]), ['customer_id', 'created_at'])
                );

                $rows = [];
            }
        }

        // إدخال آخر دفعة متبقية
        if ($rows !== []) {
            DB::table('customers')->upsert(
                $rows,
                ['customer_id'],
                array_diff(array_keys($rows[0]), ['customer_id', 'created_at'])
            );
        }

        fclose($file);
    }
}
