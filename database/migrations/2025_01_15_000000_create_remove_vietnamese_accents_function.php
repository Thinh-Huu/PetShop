<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateRemoveVietnameseAccentsFunction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Create MySQL function to remove Vietnamese accents
        DB::unprepared("
            DROP FUNCTION IF EXISTS remove_vietnamese_accents;
            
            CREATE FUNCTION remove_vietnamese_accents(str TEXT)
            RETURNS TEXT CHARSET utf8mb4 COLLATE utf8mb4_unicode_ci
            DETERMINISTIC
            BEGIN
                DECLARE result TEXT;
                SET result = str;
                
                -- Replace Vietnamese characters with their non-accented equivalents
                SET result = REPLACE(result, 'à', 'a');
                SET result = REPLACE(result, 'á', 'a');
                SET result = REPLACE(result, 'ạ', 'a');
                SET result = REPLACE(result, 'ả', 'a');
                SET result = REPLACE(result, 'ã', 'a');
                SET result = REPLACE(result, 'â', 'a');
                SET result = REPLACE(result, 'ầ', 'a');
                SET result = REPLACE(result, 'ấ', 'a');
                SET result = REPLACE(result, 'ậ', 'a');
                SET result = REPLACE(result, 'ẩ', 'a');
                SET result = REPLACE(result, 'ẫ', 'a');
                SET result = REPLACE(result, 'ă', 'a');
                SET result = REPLACE(result, 'ằ', 'a');
                SET result = REPLACE(result, 'ắ', 'a');
                SET result = REPLACE(result, 'ặ', 'a');
                SET result = REPLACE(result, 'ẳ', 'a');
                SET result = REPLACE(result, 'ẵ', 'a');
                
                SET result = REPLACE(result, 'è', 'e');
                SET result = REPLACE(result, 'é', 'e');
                SET result = REPLACE(result, 'ẹ', 'e');
                SET result = REPLACE(result, 'ẻ', 'e');
                SET result = REPLACE(result, 'ẽ', 'e');
                SET result = REPLACE(result, 'ê', 'e');
                SET result = REPLACE(result, 'ề', 'e');
                SET result = REPLACE(result, 'ế', 'e');
                SET result = REPLACE(result, 'ệ', 'e');
                SET result = REPLACE(result, 'ể', 'e');
                SET result = REPLACE(result, 'ễ', 'e');
                
                SET result = REPLACE(result, 'ì', 'i');
                SET result = REPLACE(result, 'í', 'i');
                SET result = REPLACE(result, 'ị', 'i');
                SET result = REPLACE(result, 'ỉ', 'i');
                SET result = REPLACE(result, 'ĩ', 'i');
                
                SET result = REPLACE(result, 'ò', 'o');
                SET result = REPLACE(result, 'ó', 'o');
                SET result = REPLACE(result, 'ọ', 'o');
                SET result = REPLACE(result, 'ỏ', 'o');
                SET result = REPLACE(result, 'õ', 'o');
                SET result = REPLACE(result, 'ô', 'o');
                SET result = REPLACE(result, 'ồ', 'o');
                SET result = REPLACE(result, 'ố', 'o');
                SET result = REPLACE(result, 'ộ', 'o');
                SET result = REPLACE(result, 'ổ', 'o');
                SET result = REPLACE(result, 'ỗ', 'o');
                SET result = REPLACE(result, 'ơ', 'o');
                SET result = REPLACE(result, 'ờ', 'o');
                SET result = REPLACE(result, 'ớ', 'o');
                SET result = REPLACE(result, 'ợ', 'o');
                SET result = REPLACE(result, 'ở', 'o');
                SET result = REPLACE(result, 'ỡ', 'o');
                
                SET result = REPLACE(result, 'ù', 'u');
                SET result = REPLACE(result, 'ú', 'u');
                SET result = REPLACE(result, 'ụ', 'u');
                SET result = REPLACE(result, 'ủ', 'u');
                SET result = REPLACE(result, 'ũ', 'u');
                SET result = REPLACE(result, 'ư', 'u');
                SET result = REPLACE(result, 'ừ', 'u');
                SET result = REPLACE(result, 'ứ', 'u');
                SET result = REPLACE(result, 'ự', 'u');
                SET result = REPLACE(result, 'ử', 'u');
                SET result = REPLACE(result, 'ữ', 'u');
                
                SET result = REPLACE(result, 'ỳ', 'y');
                SET result = REPLACE(result, 'ý', 'y');
                SET result = REPLACE(result, 'ỵ', 'y');
                SET result = REPLACE(result, 'ỷ', 'y');
                SET result = REPLACE(result, 'ỹ', 'y');
                
                SET result = REPLACE(result, 'đ', 'd');
                
                -- Uppercase
                SET result = REPLACE(result, 'À', 'A');
                SET result = REPLACE(result, 'Á', 'A');
                SET result = REPLACE(result, 'Ạ', 'A');
                SET result = REPLACE(result, 'Ả', 'A');
                SET result = REPLACE(result, 'Ã', 'A');
                SET result = REPLACE(result, 'Â', 'A');
                SET result = REPLACE(result, 'Ầ', 'A');
                SET result = REPLACE(result, 'Ấ', 'A');
                SET result = REPLACE(result, 'Ậ', 'A');
                SET result = REPLACE(result, 'Ẩ', 'A');
                SET result = REPLACE(result, 'Ẫ', 'A');
                SET result = REPLACE(result, 'Ă', 'A');
                SET result = REPLACE(result, 'Ằ', 'A');
                SET result = REPLACE(result, 'Ắ', 'A');
                SET result = REPLACE(result, 'Ặ', 'A');
                SET result = REPLACE(result, 'Ẳ', 'A');
                SET result = REPLACE(result, 'Ẵ', 'A');
                
                SET result = REPLACE(result, 'È', 'E');
                SET result = REPLACE(result, 'É', 'E');
                SET result = REPLACE(result, 'Ẹ', 'E');
                SET result = REPLACE(result, 'Ẻ', 'E');
                SET result = REPLACE(result, 'Ẽ', 'E');
                SET result = REPLACE(result, 'Ê', 'E');
                SET result = REPLACE(result, 'Ề', 'E');
                SET result = REPLACE(result, 'Ế', 'E');
                SET result = REPLACE(result, 'Ệ', 'E');
                SET result = REPLACE(result, 'Ể', 'E');
                SET result = REPLACE(result, 'Ễ', 'E');
                
                SET result = REPLACE(result, 'Ì', 'I');
                SET result = REPLACE(result, 'Í', 'I');
                SET result = REPLACE(result, 'Ị', 'I');
                SET result = REPLACE(result, 'Ỉ', 'I');
                SET result = REPLACE(result, 'Ĩ', 'I');
                
                SET result = REPLACE(result, 'Ò', 'O');
                SET result = REPLACE(result, 'Ó', 'O');
                SET result = REPLACE(result, 'Ọ', 'O');
                SET result = REPLACE(result, 'Ỏ', 'O');
                SET result = REPLACE(result, 'Õ', 'O');
                SET result = REPLACE(result, 'Ô', 'O');
                SET result = REPLACE(result, 'Ồ', 'O');
                SET result = REPLACE(result, 'Ố', 'O');
                SET result = REPLACE(result, 'Ộ', 'O');
                SET result = REPLACE(result, 'Ổ', 'O');
                SET result = REPLACE(result, 'Ỗ', 'O');
                SET result = REPLACE(result, 'Ơ', 'O');
                SET result = REPLACE(result, 'Ờ', 'O');
                SET result = REPLACE(result, 'Ớ', 'O');
                SET result = REPLACE(result, 'Ợ', 'O');
                SET result = REPLACE(result, 'Ở', 'O');
                SET result = REPLACE(result, 'Ỡ', 'O');
                
                SET result = REPLACE(result, 'Ù', 'U');
                SET result = REPLACE(result, 'Ú', 'U');
                SET result = REPLACE(result, 'Ụ', 'U');
                SET result = REPLACE(result, 'Ủ', 'U');
                SET result = REPLACE(result, 'Ũ', 'U');
                SET result = REPLACE(result, 'Ư', 'U');
                SET result = REPLACE(result, 'Ừ', 'U');
                SET result = REPLACE(result, 'Ứ', 'U');
                SET result = REPLACE(result, 'Ự', 'U');
                SET result = REPLACE(result, 'Ử', 'U');
                SET result = REPLACE(result, 'Ữ', 'U');
                
                SET result = REPLACE(result, 'Ỳ', 'Y');
                SET result = REPLACE(result, 'Ý', 'Y');
                SET result = REPLACE(result, 'Ỵ', 'Y');
                SET result = REPLACE(result, 'Ỷ', 'Y');
                SET result = REPLACE(result, 'Ỹ', 'Y');
                
                SET result = REPLACE(result, 'Đ', 'D');
                
                RETURN LOWER(result) COLLATE utf8mb4_unicode_ci;
            END
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::unprepared("DROP FUNCTION IF EXISTS remove_vietnamese_accents;");
    }
}

