<?php
if (!function_exists('et_h')) {
    function et_h($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('et_clean_value')) {
    function et_clean_value($value) {
        $value = trim((string)$value);
        $invalid = ['', '-', 'n/a', 'na', 'null', 'your professional', 'your profession', 'carrera / título por completar'];
        return in_array(strtolower($value), $invalid, true) ? '' : $value;
    }
}

if (!function_exists('et_job_type_label')) {
    function et_job_type_label($type) {
        $raw = trim((string)$type);
        $key = strtolower(preg_replace('/\s+/u', ' ', str_replace('_', ' ', $raw)));
        $map = [
            'full-time' => 'Tiempo completo',
            'full time' => 'Tiempo completo',
            'tiempo completo' => 'Tiempo completo',
            'part-time' => 'Medio tiempo',
            'part time' => 'Medio tiempo',
            'medio tiempo' => 'Medio tiempo',
            'freelance' => 'Trabajo independiente',
            'trabajo independiente' => 'Trabajo independiente',
            'temporary' => 'Temporal',
            'temporal' => 'Temporal',
            'internship' => 'Prácticas / pasantía',
            'intern' => 'Prácticas / pasantía',
            'prácticas' => 'Prácticas / pasantía',
            'pasantía' => 'Prácticas / pasantía',
            'remote' => 'Remoto',
            'remoto' => 'Remoto',
        ];
        return $map[$key] ?? ($raw !== '' ? $raw : 'Modalidad no especificada');
    }
}

if (!function_exists('et_experience_label')) {
    function et_experience_label($value) {
        $raw = trim((string)$value);
        $key = strtolower(preg_replace('/\s+/u', ' ', $raw));
        $map = [
            'no experience' => 'Sin experiencia',
            '0 year' => 'Sin experiencia',
            '0 years' => 'Sin experiencia',
            '1 year' => '1 año',
            '2 years' => '2 años',
            '3 years' => '3 años',
            '4 years' => '4 años',
            '5 years' => '5 años',
            '6 years' => '6 años',
            '7 years' => '7 años',
            '8 years' => '8 años',
            '9 years' => '9 años',
            '10 years' => '10 años',
            '10+ years' => 'Más de 10 años',
        ];
        return $map[$key] ?? ($raw !== '' && $raw !== '-' ? $raw : 'No especificada');
    }
}

if (!function_exists('et_format_date')) {
    function et_format_date($value) {
        $value = trim((string)$value);
        if ($value === '' || $value === '-') return 'No especificada';
        foreach (['d/m/Y', 'm/d/Y', 'Y-m-d', 'd-m-Y'] as $format) {
            $date = DateTime::createFromFormat($format, $value);
            if ($date instanceof DateTime) return $date->format('d/m/Y');
        }
        $timestamp = strtotime($value);
        return $timestamp ? date('d/m/Y', $timestamp) : $value;
    }
}

if (!function_exists('et_excerpt')) {
    function et_excerpt($value, $length = 145) {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags((string)$value)));
        if ($text === '' || $text === '-') return '';
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $length) {
            return mb_substr($text, 0, $length - 1, 'UTF-8') . '…';
        }
        if (strlen($text) > $length) return substr($text, 0, $length - 3) . '...';
        return $text;
    }
}

if (!function_exists('et_application_status_label')) {
    function et_application_status_label($status) {
        $raw = trim((string)$status);
        $key = strtolower($raw);
        $map = [
            '' => 'Enviada',
            'enviada' => 'Enviada',
            'sent' => 'Enviada',
            'en revisión' => 'En revisión',
            'en revision' => 'En revisión',
            'review' => 'En revisión',
            'preseleccionado' => 'Preseleccionado',
            'preseleccionada' => 'Preseleccionado',
            'shortlisted' => 'Preseleccionado',
            'no seleccionado' => 'No seleccionado',
            'no seleccionada' => 'No seleccionado',
            'rejected' => 'No seleccionado',
            'finalizado' => 'Finalizado',
            'finalizada' => 'Finalizado',
            'closed' => 'Finalizado',
        ];
        return $map[$key] ?? ($raw !== '' ? $raw : 'Enviada');
    }
}

if (!function_exists('et_application_status_class')) {
    function et_application_status_class($status) {
        $label = et_application_status_label($status);
        $map = [
            'Enviada' => 'sent',
            'En revisión' => 'review',
            'Preseleccionado' => 'shortlisted',
            'No seleccionado' => 'rejected',
            'Finalizado' => 'finished',
        ];
        return $map[$label] ?? 'sent';
    }
}

if (!function_exists('et_application_status_options')) {
    function et_application_status_options() {
        return ['Enviada', 'En revisión', 'Preseleccionado', 'No seleccionado', 'Finalizado'];
    }
}

if (!function_exists('et_career_category_patterns')) {
    function et_career_category_patterns($career) {
        $career = strtolower(et_clean_value($career));
        if ($career === '') return [];

        $groups = [
            ['terms' => ['software','sistemas','programación','programacion','informática','informatica','tecnología','tecnologia'], 'patterns' => ['%Informatica%','%Telecomunicaciones%','%Investigacion%']],
            ['terms' => ['diseño','diseno','gráfico','grafico','multimedia'], 'patterns' => ['%Dise%','%Creativo%','%Marketing%','%Medios%']],
            ['terms' => ['administración','administracion','gestión','gestion','empresas'], 'patterns' => ['%Administracion%','%Proyectos%','%Recursos humanos%','%Comercios%']],
            ['terms' => ['contabilidad','finanzas','auditoría','auditoria'], 'patterns' => ['%Contabilidad%','%financieros%','%Revision de cuentas%']],
            ['terms' => ['turismo','hotel','gastronomía','gastronomia'], 'patterns' => ['%Turismo%','%viajes%','%Comercios%']],
            ['terms' => ['electromecánica','electromecanica','electricidad','mecánica','mecanica','industrial'], 'patterns' => ['%Ingenieria%','%Fabricacion%','%Mineria%']],
            ['terms' => ['marketing','mercadotecnia','comunicación','comunicacion'], 'patterns' => ['%Marketing%','%Medios%','%Marca%','%Creativo%']],
            ['terms' => ['talento humano','recursos humanos'], 'patterns' => ['%Recursos humanos%','%Administracion%']],
        ];

        foreach ($groups as $group) {
            foreach ($group['terms'] as $term) {
                if (strpos($career, $term) !== false) return $group['patterns'];
            }
        }

        $words = preg_split('/[^\p{L}\p{N}]+/u', $career, -1, PREG_SPLIT_NO_EMPTY);
        $stop = ['tecnologia','tecnología','superior','en','de','del','la','el','y','carrera','titulo','título'];
        $patterns = [];
        foreach ($words as $word) {
            if ((function_exists('mb_strlen') ? mb_strlen($word, 'UTF-8') : strlen($word)) < 5 || in_array($word, $stop, true)) continue;
            $patterns[] = '%' . $word . '%';
            if (count($patterns) >= 3) break;
        }
        return $patterns;
    }
}

if (!function_exists('et_alert_message')) {
    function et_alert_message($code, $fallback = '') {
        $map = [
            '1123' => 'Registro completado correctamente. Ya puedes iniciar sesión.',
            '4568' => 'No fue posible completar la solicitud. Revisa los datos e inténtalo nuevamente.',
            '0927' => 'Este correo ya fue registrado. Inicia sesión o utiliza otro correo.',
            '0346' => 'Correo o contraseña incorrectos.',
            '9837' => 'Perfil actualizado correctamente.',
            '9564' => 'Contraseña actualizada correctamente.',
            '2305' => 'Certificación agregada correctamente.',
            '0521' => 'Certificación eliminada correctamente.',
            '9367' => 'Idioma agregado correctamente.',
            '0591' => 'Idioma eliminado correctamente.',
            '8763' => 'Idioma actualizado correctamente.',
            '6734' => 'Certificación actualizada correctamente.',
            '9843' => 'Vacante publicada correctamente.',
            '1964' => 'Curso o taller agregado correctamente.',
            '9210' => 'Experiencia laboral agregada correctamente.',
            '9215' => 'Experiencia laboral actualizada correctamente.',
            '0593' => 'Experiencia laboral eliminada correctamente.',
            '9522' => 'Curso o taller eliminado correctamente.',
            '2303' => 'Registro académico agregado correctamente.',
            '1521' => 'Registro académico eliminado correctamente.',
            '3214' => 'Registro académico actualizado correctamente.',
            '2380' => 'Referencia agregada correctamente.',
            '7642' => 'Referencia actualizada correctamente.',
            '0173' => 'Vacante eliminada correctamente.',
            '0369' => 'Vacante actualizada correctamente.',
            '2974' => 'No fue posible enviar el mensaje.',
            '5634' => 'Mensaje enviado correctamente.',
            '3091' => 'Contraseña cambiada correctamente.',
            '3591' => 'No fue posible actualizar la contraseña.',
            '2290' => 'El certificado debe pesar como máximo 1 MB.',
            '2490' => 'El documento académico debe pesar como máximo 1 MB.',
            '5790' => 'Curso o taller actualizado correctamente.',
            '3478' => 'La imagen debe pesar como máximo 1 MB.',
            '6789' => 'Documento adjunto agregado correctamente.',
            '6784' => 'Documento adjunto eliminado correctamente.',
            '7764' => 'Documento adjunto actualizado correctamente.',
            '9517' => 'Referencia eliminada correctamente.',
            'appstatus' => 'Estado de la postulación actualizado correctamente.',
            'appstatuserror' => 'No fue posible actualizar el estado de la postulación.',
        ];
        return $map[(string)$code] ?? ($fallback !== '' ? $fallback : 'Operación completada.');
    }
}
?>
