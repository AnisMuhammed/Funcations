<?php

// حساب طول النص
echo strlen("Anis"); 



//  عدّ الكلمات داخل النص
echo str_word_count("Hello world"); 



// تحويل النص إلى حروف كبيرة
echo strtoupper("anis"); 



//  تحويل النص إلى حروف صغيرة
echo strtolower("HELLO"); 



//  أول حرف من الكلمة يصبح كبير Capital
echo ucfirst("anis"); 



//  أول حرف من كل كلمة Capital
echo ucwords("anis mohammed"); 



//  حذف المسافات من بداية ونهاية النص
echo trim("  hello  "); 



//حذف المسافات من اليسار فقط
echo ltrim("   anis"); 



//  حذف المسافات من اليمين فقط
echo rtrim("anis   "); 



//  قص جزء من النص (start, length)
echo substr("Hello", 1, 3); 



//  استبدال كلمة بكلمة
echo str_replace("Hello", "Hi", "Hello Anis"); 



//  البحث عن كلمة داخل النص (ترجع رقم)
echo strpos("Hello Anis", "Anis"); 



//  تحويل النص إلى مصفوفة حسب فاصل
print_r(explode(" ", "Hello world"));



//  تحويل مصفوفة إلى نص
echo implode("-", ["2025","11","23"]); 



//  مقارنة نصين (ترجع 0 إذا متساويين)
echo strcmp("Anis","Anis"); 



//  حماية النص قبل عرضه في HTML
echo htmlspecialchars("<h1>Anis</h1>");



//  تحويل السطر الجديد إلى <br>
echo nl2br("Hello\nAnis");



//  تنسيق الأرقام
echo number_format(10000);

//__________________________________________________________________

//  إنشاء مصفوفة
$arr = array(1, 2, 3);


//  دمج مصفوفتين
$a = [1, 2];
$b = [3, 4];
print_r(array_merge($a, $b));



//  إضافة عنصر إلى آخر المصفوفة
$arr = [1, 2];
array_push($arr, 3);



//  حذف آخر عنصر
$arr = [1, 2, 3];
array_pop($arr);



//  هل القيمة موجودة داخل المصفوفة؟
echo in_array("apple", ["banana", "apple"]);



//  البحث عن قيمة وإرجاع المفتاح
echo array_search("apple", ["banana", "apple"]);


//  — إرجاع كل المفاتيح
print_r(array_keys(["name"=>"Anis","age"=>20]));



//  إرجاع كل القيم بدون المفاتيح
print_r(array_values(["name"=>"Anis","age"=>20]));



//  — ترتيب القيم تصاعديًا (يحذف المفاتيح)
$arr = [3,1,2];
sort($arr);



//  ترتيب تنازلي (من الكبير إلى الصغير)
$arr = [3,1,2];
rsort($arr);



//  ترتيب حسب القيمة مع الحفاظ على المفاتيح
$arr = ["b"=>3, "a"=>1, "c"=>2];
asort($arr);



//  ترتيب حسب المفتاح
$arr = ["b"=>3, "a"=>1, "c"=>2];
ksort($arr);



//  قص جزء من المصفوفة
print_r(array_slice([1,2,3,4], 1, 2));



//  تقسيم المصفوفة إلى مجموعات
print_r(array_chunk([1,2,3,4], 2));


//  تنفيذ دالة على كل عنصر
$arr = [1,2,3];
$res = array_map(fn($x)=>$x*2, $arr);



// تصفية المصفوفة حسب شرط
$arr = [1,2,3,4];
$res = array_filter($arr, fn($x)=>$x % 2 == 0);



//  — جمع عناصر المصفوفة
echo array_sum([1,2,3]);



// — ضرب كل العناصر
echo array_product([1,2,3]);


?>








