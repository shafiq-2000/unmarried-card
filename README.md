# Bachelor Card Generator (অবিবাহিত কার্ড জেনারেটর)

একটি প্রিমিয়াম এবং ইন্টারেক্টিভ ডিজিটাল কার্ড জেনারেটর, যা দিয়ে ব্যবহারকারীরা মুহূর্তের মধ্যেই তাদের নিজস্ব **ব্যাচেলর আইডি কার্ড** তৈরি করতে পারবেন। এটি মূলত একটি প্র্যাঙ্ক বা মজার প্রজেক্ট যা সরকারি কার্ডের মতো লুক এবং চমৎকার ৩ডি ইফেক্ট দিয়ে তৈরি।

##  Live Demo
আপনার কার্ডটি এখনই তৈরি করুন: [https://unmarriedcard.shafiqdevs.com/](https://unmarriedcard.shafiqdevs.com/)

---

##  বিশেষ বৈশিষ্ট্য (Features)
- **Real-time Customization:** নাম এবং ছবি আপলোড করার সাথে সাথে লাইভ প্রিভিউ দেখা যায়।
- **Dynamic QR Code:** ব্যবহারকারীর তথ্যের ভিত্তিতে স্বয়ংক্রিয়ভাবে কিউআর কোড জেনারেট হয়।
- **High-Quality Download:** `html2canvas` ব্যবহার করে পরিষ্কার ও উচ্চ রেজোলিউশনের ইমেজ ডাউনলোড করার সুবিধা।
- **Unique Visitor Counter:** টেক্সট ফাইল ভিত্তিক পিএইচপি কাউন্টার (ডেটাবেজ ছাড়াই ইউনিক ভিজিটর ট্র্যাকিং)।
- **Fully Responsive:** মোবাইল, ট্যাবলেট এবং পিসি - সব ডিভাইসেই নিখুঁতভাবে দেখাবে।
- **Privacy Focused:** সকল প্রসেসিং ইউজারের ব্রাউজারে হয়, কোনো ছবি বা তথ্য সার্ভারে আপলোড হয় না।

---

## প্রযুক্তি (Tech Stack)
এই প্রজেক্টটি তৈরিতে ব্যবহার করা হয়েছে:
- **Frontend:** HTML5, CSS3 (Custom 3D Transforms), JavaScript (ES6)
- **Libraries:** 
  - [html2canvas](https://html2canvas.hertzen.com/) (কার্ড ডাউনলোডের জন্য)
  - [FontAwesome](https://fontawesome.com/) (আইকনের জন্য)
  - [QR Server API](https://goqr.me/api/) (কিউআর কোডের জন্য)
- **Backend:** PHP (ইউনিক ভিজিটর কাউন্টার এবং আইপি লগার এর জন্য)

---

##  যেভাবে ব্যবহার করবেন (How to Run)
১. রিপোজিটরি ক্লোন করুন:
   ```bash
   git clone https://github.com/yourusername/bachelor-card-generator.git

২. আপনার লোকাল সার্ভারে (XAMPP/WAMP) প্রজেক্টটি রাখুন (যেহেতু এতে PHP কাউন্টার আছে)।
৩. ব্রাউজারে index.php ফাইলটি ওপেন করুন।

 ফাইল স্ট্রাকচার (Folder Structure)
code
Text
├── index.php         # প্রধান ইন্টারফেস এবং HTML কোড
├── counter.php       # ইউনিক ভিজিটর কাউন্টার লজিক
├── count.txt         # মোট ভিজিটর সংখ্যা জমা রাখার ফাইল
├── ips.txt           # ভিজিটরদের আইপি জমা রাখার ফাইল
└── assets/           # ছবি এবং আইকন ফোল্ডার

👨‍💻 ডেভেলপার
Md Shafiqul Islam
Portfolio: https://shafiqdevs.com/
LinkedIn: https://www.linkedin.com/in/shafiqul-islam-419a87254/
Email: engr.shafiq20@yahoo.com