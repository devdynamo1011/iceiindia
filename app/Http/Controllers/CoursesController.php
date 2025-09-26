<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class CoursesController extends Controller
{
    public function index()
    {
        $courses = [
            "0_CThum.png" => [
                "title" => "C Programming",
                "short_description" => "Learn the basics of structured programming with C language."
            ],
            "1_CPPThum.png" => [
                "title" => "C++ Programming",
                "short_description" => "Master object-oriented programming concepts using C++."
            ],
            "2_1_JavaThum.png" => [
                "title" => "Java Programming",
                "short_description" => "Learn Java from scratch with practical coding examples."
            ],
            "2_2_JavaAdvThum.png" => [
                "title" => "Advanced Java",
                "short_description" => "Dive deeper into advanced Java concepts and frameworks."
            ],
            "3_HTMLThum.png" => [
                "title" => "HTML",
                "short_description" => "Learn to create and structure web pages using HTML."
            ],
            "4_PSThum.png" => [
                "title" => "Photoshop",
                "short_description" => "Edit photos and create stunning designs with Photoshop."
            ],
            "5_illustratorThum.png" => [
                "title" => "Illustrator",
                "short_description" => "Design vector graphics and digital illustrations."
            ],
            "6_CSSThum.png" => [
                "title" => "CSS",
                "short_description" => "Style websites with cascading style sheets for modern layouts."
            ],
            "7_JavaScriptThum.png" => [
                "title" => "JavaScript",
                "short_description" => "Add interactivity and logic to web applications with JS."
            ],
            "8_JqueryThum.png" => [
                "title" => "jQuery",
                "short_description" => "Simplify JavaScript programming with jQuery library."
            ],
            "9_BootstrapThum.png" => [
                "title" => "Bootstrap",
                "short_description" => "Build responsive websites quickly using Bootstrap."
            ],
            "10_ReactJSThum.png" => [
                "title" => "ReactJS",
                "short_description" => "Create powerful and reusable UI components with React."
            ],
            "11_WordThum.png" => [
                "title" => "MS Word",
                "short_description" => "Learn to create, edit, and format professional documents."
            ],
            "12_1_BasicExcelThum.png" => [
                "title" => "Basic Excel",
                "short_description" => "Learn spreadsheet basics, formulas, and charts in Excel."
            ],
            "12_2_AdvExcelThum.png" => [
                "title" => "Advanced Excel",
                "short_description" => "Master advanced formulas, macros, and data analysis."
            ],
            "13_PowerPointThum.png" => [
                "title" => "PowerPoint",
                "short_description" => "Create professional presentations with animations."
            ],
            "14_CorelDrawThum.png" => [
                "title" => "CorelDraw",
                "short_description" => "Design layouts, logos, and vector graphics with CorelDraw."
            ],
            "15_NodeJSThum.png" => [
                "title" => "NodeJS",
                "short_description" => "Build scalable server-side applications with Node.js."
            ],
            "16_AngularThum.png" => [
                "title" => "Angular",
                "short_description" => "Develop dynamic single-page applications with Angular."
            ],
            "17_MongoDBThum.png" => [
                "title" => "MongoDB",
                "short_description" => "Learn NoSQL database concepts using MongoDB."
            ],
            "18_1_CorePythonThum.png" => [
                "title" => "Core Python",
                "short_description" => "Learn the basics and advance of Python programming "
            ],
            "18_2_AdvPythonThum.png" => [
                "title" => "Advanced Python",
                "short_description" => "Master advanced Python concepts and frameworks."
            ],
            "19_MySQLThum.png" => [
                "title" => "MySQL",
                "short_description" => "Learn relational database management with MySQL."
            ],
            "20_MSSQLServerThum.png" => [
                "title" => "MS SQL Server",
                "short_description" => "Work with Microsoft SQL Server for enterprise databases."
            ],
            "21_ChatGPTThum.png" => [
                "title" => "ChatGPT",
                "short_description" => "Learn to use AI with ChatGPT for productivity and projects."
            ],
            "22_CsharpThum.png" => [
                "title" => "C# Programming",
                "short_description" => "Learn modern programming with C# language."
            ],
            "23_VBDotNetThum.png" => [
                "title" => "VB .NET",
                "short_description" => "Develop applications using Visual Basic .NET framework."
            ],
            "24_ASPDotNetThum.png" => [
                "title" => "ASP .NET",
                "short_description" => "Build dynamic web apps with ASP .NET framework."
            ],
            "25_DotnetCoreThum.png" => [
                "title" => ".NET Core",
                "short_description" => "Cross-platform development using .NET Core."
            ],
            "26_PowerBIThum.png" => [
                "title" => "Power BI",
                "short_description" => "Visualize and analyze data using Power BI dashboards."
            ],
            "27_QuickbooksThum.png" => [
                "title" => "QuickBooks",
                "short_description" => "Manage accounts and finances with QuickBooks software."
            ],
            "28_TallyThum.png" => [
                "title" => "Tally Prime",
                "short_description" => "Learn accounting and GST compliance using Tally Prime."
            ],
            "34_DigitalMarketingThum.png" => [
                "title" => "Digital Marketing",
                "short_description" => "Learn SEO, SEM, social media, google analitics and online branding."
            ],
            "35_DataStructureThum.png" => [
                "title" => "Data Structures",
                "short_description" => "Understand data structures and algorithms for coding."
            ],
            "36_ReactNativeThum.png" => [
                "title" => "React Native",
                "short_description" => "Develop mobile applications with React Native."
            ],
            "37_LaravelThum.png" => [
                "title" => "Laravel",
                "short_description" => "Learn PHP framework Laravel for web development."
            ],
            "38_DjangoThum.png" => [
                "title" => "Django",
                "short_description" => "Build powerful web applications with Django framework."
            ]
        ];
        return view('courses', compact('courses'));
    }
}