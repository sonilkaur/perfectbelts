<?php

use Illuminate\Support\Str;

/**
 * constant created for date formatting
 */
define('DB_DATE', 'Y-m-d');
define('DB_TIME', 'H:i:s');
/**
 * Method is used to get current date with time (if need)
 * @author Sonil Kaur
 * @created 02-11-2024 12:30 PM
 * @param bool $time
 * @return string
 */
function currentDate($time = false)
{
    return ($time) ? date('Y-m-d H:i:s') : date('Y-m-d');
}

/**
 * Method is used to get current date with time
 * @author Sonil Kaur
 * @created 02-11-2024 12:30 PM
 * @return string
 */
function currentTime()
{
    return date(DB_TIME);
}

/**
 * Method is used to get date with specific date format
 * @author Sonil Kaur
 * @created 02-11-2024 12:30 PM
 * @param string $date
 * @param string $format
 * @return string|null
 */
function dateFormat($date = '', $format = '')
{
    $format = ($format == '') ? DB_DATE : $format;
    return (!empty($date) && $date != '0000-00-00') ? date($format, strtotime($date)) : null;
}
/**
 * Method is used to print exception message
 * @author Sonil Kaur
 * @created 30-10-2024 12:30 PM
 * @param mixed $exception
 * @return string
 */
function exception($exception)
{
    return $exception->getMessage() . ' ' . $exception->getFile() . ' ' . $exception->getLine();
}
/**
 * Method is used get response (validation + json response)
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM

 * @param bool|false $success
 * @param int $status
 * @param string $message
 * @param string $url
 * @param string $title
 * @param array $extra
 * @return string
 */
function validationResponse($success = false, $status = 0, $message = "", $url = "", $title = '', $extra = [])
{
    if (!is_bool($status) && $status == 207) {
        $message = validationError($message);
    }

    return json_encode([
        'success' => $success,
        'status' => $status,
        'message' => $message,
        'url' => $url,
        'title' => $title
    ] + $extra);
}
/**
 * Method is used to get validation error (if any) - used in validation response
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @param array $errors
 * @param bool $single
 * @return null|string
 */
function validationError($errors = [], $single = false)
{
    $error = [];
    foreach ($errors->toArray() as $key => $value) {
        if ($single) {
            return $value[0];
        } else {
            $error[$key] = $value[0];
        }
    }
    return $error;
}
/**
 * Method is used to get admin user tyoe
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @param array $errors
 * @param bool $single
 * @return null|string
 */
function userType($key = null)
{
    $values = [
        1 => 'Admin',
        2 => 'Agent',
    ];

    return isset($key) ? $values[$key] : $values;
}
/**
 * Method is used to get admin user tyoe
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @param array $errors
 * @param bool $single
 * @return null|string
 */
function visitType($key = null)
{
    $values = [
        1 => 'IN',
        2 => 'OUT',
    ];

    return isset($key) ? $values[$key] : $values;
}
/**
 * Method is used to send mail
 * @author Sonil Kaur
 * @created 30-10-2024 12:30 PM
 * @param string $view
 * @param array $data
 * @param string $subject
 * @param string $to
 * @param string $filename
 * @param array $bcc
 * @return bool|string
 */
function sendMail($view = "", $data = [], $subject = "", $to, $filename = '', $bcc = [])
{
    try {
        \Mail::send($view, $data, function ($message) use ($subject, $to, $bcc, $filename) {
            $message->to($to)->subject($subject);
            if ($filename != '') {
                $message->attach($filename);
            }
            if (!empty($bcc)) {
                $message->bcc($bcc);
            }
        });
    } catch (Exception $e) {
        return exception($e, true);
    }
    return true;
}
/**
 * Method to get Default pagination limits
 * @author Sonil Kaur
 * @created 02-11-2024 5:29 pm
 *
 * @param int $default
 * @return string
 */
function defaultPerPage($default = 20)
{
    return $default;
}

/**
 * Method is used to get admin user tyoe
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @param array $errors
 * @param bool $single
 * @return null|string
 */
function bondStatus($key = null)
{
    $values = [
        1 => 'Available',
        2 => 'Assigned',
        3 => 'Expired',
    ];

    return isset($key) ? $values[$key] : $values;
}

/**
 * Method to get pagination limits
 * @author Sonil Kaur
 * @created 05/11/2024 12:30 PM
 *
 * @return string
 */
function paginationLimitOptions()
{
    $numberArray = [
        10 => 10,
        20 => 20,
        50 => 50,
        100 => 100,
        300 => 300,
        500 => 500
    ];
    return $numberArray;
}
/**
 * Method is used to get admin user tyoe
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @param array $errors
 * @param bool $single
 * @return null|string
 */
function clientStatus($key = null)
{
    $values = [
        1 => 'Active',
        0 => 'In-active'
    ];

    return isset($key) ? $values[$key] : $values;
}

/**
 * Method is used to upload and remove existing image
 * @author Sonil Kaur
 * @created 04-11-2024  12:30 PM
 * @param string $name
 * @param string $oldImage
 * @param string $path
 * @param int $thumbWidth
 * @param int $thumbHeight
 * @param bool|true $compress
 * @return array
 */
function uploadImage($name = "image", $oldImage = "", $path = '')
{
    $destinationUrl = "";
    $status = false;
    $message =  "";
    if (isset($_FILES[$name]['name']) && !empty($_FILES[$name]['name'])) {
        $targetDir = ($path == '') ? 'uploads/' : $path;
        $tempName = $_FILES[$name]['tmp_name'];
        $fileName = basename($_FILES[$name]['name']);
        $fileName = strtolower(str_replace(' ', '', $fileName));
        $folderPath = public_path($targetDir);
        if (!File::isDirectory($folderPath)) {
            File::makeDirectory($folderPath, 0777, true, true);
        }
        if (file_exists($targetDir . $fileName)) {
            $fileName =  rand() . $fileName;
        }

        $targetFile = $targetDir . $fileName;
        $destinationUrl = $targetFile;
        move_uploaded_file($tempName, $destinationUrl);
        $status = true;

        if ($status) {
            if (($oldImage != "") && file_exists(ROOT . '/' . $oldImage)) {
                unlink(ROOT . '/' . $oldImage);
            }
        }
    }
    return ['status' => $status, 'message' => $message, 'image_path' => $destinationUrl];
}
/**
 * Method is used to get image path
 * @author Sonil Kaur
 * @created 05/11/2024 12:30 PM
 * @param $path
 * @param $print
 * @return string
 */
function getImagePath($path, $print = true)
{
    $image = config('constants.DUMMY_USER');
    if (is_string($path) && $path != "" && file_exists(ROOT . "/" . $path)) {
        $image = $path;
    }

    $image = asset($image);
    if ($print) {
        return $image;
    } else {
        echo $image;
    }
}
/**
 * Method is used to get assign bond status
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @param array $errors
 * @param bool $single
 * @return null|string
 */
function AssignStatus($key = null)
{
    $values = [
        1 => 'Assigned',
        2 => 'Executed',
        3 => 'Forfeiture',
        4 => 'Exoneration'
    ];

    return isset($key) ? $values[$key] : $values;
}
function currency()
{
    return "$";
}

/**
 * Method is used to get lead status
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @return null|string
 */
function leadStatus($key = null)
{
    $values = [
        1 => 'New',
        2 => 'Contacted',
        3 => 'In Progress',
        4 => 'Closed',
    ];

    return isset($key) ? $values[$key] : $values;
}

/**
 * Method is used to get lead status
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @return null|string
 */
function leadColor($key = null)
{
    $values = [
        1 => 'badge-success',
        2 => 'badge-primary',
        3 => 'badge-info',
        4 => 'badge-danger',
    ];

    return isset($key) ? $values[$key] : $values;
}

/**
 * Method is used to get parent_id
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @return null|string
 */
function parentId()
{

    return session('parent_id') ?? '';
}

/**
 * Method is used to get userId
 * @author Sonil Kaur
 * @created 29-10-2024 12:30 PM
 * @return null|string
 */
function userId()
{

    return session('admin_id') ?? '';
}



function formatTimeToHoursMinutes(?string $time): string
{
    // Handle null or empty
    if (empty($time)) {
        return '-';
    }

    // Make sure time looks like HH:MM
    if (!preg_match('/^\d{1,3}:\d{2}$/', $time)) {
        return '-';
    }

    [$hours, $minutes] = explode(':', $time);

    $hours   = (int) $hours;   // can be > 24
    $minutes = (int) $minutes;

    $parts = [];

    if ($hours > 0) {
        $parts[] = $hours . ' ' . Str::plural('hour', $hours);
    }

    if ($minutes > 0) {
        $parts[] = $minutes . ' ' . Str::plural('minute', $minutes);
    }

    // If both 0 → show "0 minutes" or just "-"
    return !empty($parts) ? implode(' ', $parts) : '0 minutes';
}
