**CS312: Web Applications Development  
                  Framing System**  
Web App Dev Assessment 1: Frame cost estimator  
_____
**Setup**  
- Create ./secrets.php and populate with your database `host`, `username`, `password` and `database`. You may use this template:
```php
define("DATABASE",
    [
        "HOST"      => "",
        "DB"        => "",
        "USERNAME"  => "",
        "PASSWORD"  => ""
    ]
);
```
- Failing to do this will result in the error `No database credentials supplied. Please include these in secrets.php and try again` 
____
This assessment is in layers - you must do basic layers before moving on.   
You should make a very good attempt at, say, layer C before moving on to layer D. If you do not attempt layer C you cannot get marks for layers D onwards.  

You should create a new folder on devweb for this project. As an element of privacy you should name this folder with random letters (maybe picking one from https://devweb3000.cis.strath.ac.uk/~aes02112/312/random.php )

A: Simple Price (up to 18/40) 
Implement the form as shown below in the file index.html submitting to a script in file framing.php  . The price in pounds (£) is calculated as follows where A is the area of the frame in m2:

Price = A2 + 90A + 5 

The input is in mm, you should convert to m and reply on submission informing the user of the framing price (in pounds and whole pence). For example: for a 220x150 mm frame the system will reply: Your frame will cost £7.97.



B: Complex Price (up to 22/40)
Update your form to look like the form below, in particular:

Add a pop up menu for units (mm, cm, and inch) and convert them internally to m.
Add a postage price choice. Postage is based on the longest edge (L = max (width, height) , in meters). Standard postage costs 3L+4 pounds while rapid costs 4L+8.

On submission calculate the cost for framing, postage and a total. For example: for a 220x150 mm frame with rapid postage the system will reply: Your frame will cost £7.97 plus rapid postage of £8.88 giving a total price of £16.85.



C: Mailed confirmation (up to 24/40)
Add an email field to the form and send the quotation by email to the user when submitted. The email should be plain text and contain the same information as displayed on screen.

D: Safe Form (up to 32/40)

Add error checking to the PHP for invalid or missing entries. If an error is found, show the form back to the user with their initial inputs as they were plus a warning notice, for example if the user input width and email but not the height you redisplay the form with the width and email completed and a warning that height must be entered. The width and height must be non-empty, numeric and between 0.2 and 2.0 m (or equivalent in other units), the email should be non-empty and in a valid email format. If the user goes directly to framing.php it should not show errors (i.e. give no errors if everything is empty).

Note: For this exercise you should avoid JavaScript or HTML5 verification - use plain text input fields (not number, email) and no size restrictions - this allows PHP to do it’s work but is generally bad practice!

E: Save Requests (up to 40/40)
Design and create a MySQL database in PHPMyAdmin.  Add code to your PHP to save all framing calculations in the database. 

You should add a checkbox to the form to ask users to opt-in to "Receive mail about my framing calculation" and only save into the database if this is ticked. You should not complain if the email field is empty if the opt-in is not ticked. 

Add a new page - getrequests.php that lists the entries in the database as a simple HTML form. No password or security is needed for this exercise, though in real life that would breach data protection laws as emails are personal data.

Submission Info
This is a solo exercise – you may discuss potential solutions with each other but your final submission must be your own. No copying of code permitted from others in the class. You may use code from lecture slides, sources and videos and small pieces of code from w3schools (a few lines max at a time). Your HTML should be clean HTML5 and pass validation tests. This exercise is about HTML, PHP and MySQL (there are no marks for JavaScript or CSS). You should not use frameworks in this exercise but pure HTML/PHP.

Submission is in three parts:

devweb:  Final code must be on DEVWEB and must not be edited after your MyPlace submission.
GitLab:  You should push each stage to GitLab as you complete it. The final push must be made before your MyPlace submission. Individual instructions will be sent for GitLab.
MyPlace PDF: You should submit a single page PDF on MyPlace containing the following:
Your name and student registration number
A clear statement of what you have done (e.g. “I have done up to level D but no email checks”)
The URL of your form on DEVWEB as a clickable link
The following statement: The code on devweb and pushed to GitLab is entirely my own work. No code has been copied from classmates or from internet sources apart from w3schools and in-class samples. 
Normally the easiest is to create the PDF is in a word processor and save as PDF (this normally makes the link clickable). 

You can make a good start by end of week 3 with all required material covered by week 4.

Standard late submission and illness rules apply. If you are ill you must certify on Pegasus and email before the deadline.

Feedback and marks return
Marks will be released by Thursday, 19 November 2020, 9:00 PM.