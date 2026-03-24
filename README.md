# COMP 353 PROJECT: CopyForward Publishing System (CFP)

CopyForward Publishing (CFP) is a web application designed to support open access textbook publishing, charitable donations, plagiarism reviews and internal communication among members. This project supports multiple user roles such as Members, Authors, Moderators and Administrators, and includes their required functionalities. 

This system is implemented using PHP for server side logic; HTML and CSS for frontend development; MySQL for backend development; and Apache on a LAMP server to deploy the environment. An AITS server can also be used for deployment.

## Team Information
* Group #12 Members
  - Edward Boca (40245954)
  - Santiago Restrepo Diaz (40212913)
  - Asley Kate Antonio (40240741)
  - Thomas Meyer (40250133)
* Group Account Information
  - MySQL username: nvc353_2
  - MySQL server name: nvc353.encs.concordia.ca
  - Database name: nvc353_2
  - Database password: muddyspoon65

## Files Included in Submission 
* database/
  * cfp_db.sql
  * populatetables.sql
  * fulldatabase.sql
* classes/
  * assets/
    * style.css
  * admin_charities.php
  * admin_committees.php
  * admin_dashboard.php
  * admin_member.php
  * admin_moderation.php
  * admin_review_updates.php
  * admin_view_authors.php
  * admin_view_members.php
  * admin_view_texts.php
  * author_home.php
  * browse_texts.php
  * committee_discussion.php
  * committee_vote.php
  * committees.php
  * db.php
  * donate.php
  * download.php
  * exit_text.php
  * footer.php
  * header.php
  * index.php
  * join_committee.php
  * login.php
  * logout.php
  * member_dashboard.php
  * messages.php
  * plagiarized_texts.php
  * route.php
  * signup.php
  * text_detail.php
  * upload_text.php
  * view_comments.php

## Installation Instructions (LAMP)
1. Download XAMPP according to the operating system used
  - Ensure that the following components are selected during the installation: Apache, MySQL, PHP, phpMyAdmin
2. Clone the Comp353Project repository to your local computer
3. Open the XAMPP Control Panel
4. Configure Apache to run the Comp353Project files
  - Click on “Config” for “Apache”
  - Click on “Apache (httpd.conf)”
  - In the text file, navigate to the line with “DocumentRoot”, and change it to wherever your local clone of the github repo is located
    - For example, if a clone is found under “C:/GitRepos/Comp353Project”, the line with “DocumentRoot” will be replaced to: "C:/GitRepos/Comp353Project"
  - Similarly, in the text file, navigate to the line with “Directory”, and change it to wherever your local clone of the github repo is located
5. In the XAMPP Control Panel, click “Start” for both “Apache” and “MySQL” 
6. Click on “Admin” for “MySQL” to open phpMyAdmin
  - Navigate to the “Databases” tab at the top of the screen
  - Enter a name for the database in the “Create database” box and click “Create”
    - Ensure that the name entered is the same as in the "dbname" field in the file db.php 
  - Navigate to the “SQL” tab at the top of the screen
  - Use SQL code in the file “fulldatabase.sql” to create and populate tables
  - Click “Go” 
7. Click on “Admin” for “Apache” to open the web page

## Installation Instructions (AITS)
1. Open Terminal
2. ssh netname@login.encs.concordia.ca
  - Enter “yes” if required and enter password
3. While working on the project: cd /groups/n/nv_comp353_2
  - This is the directory to cd into and use while working on the project (not available on web server)
4. To deploy: cd /www/groups/n/nv_comp353_2
  - This is the directory to cd into to place all files to be viewable on the web (to deploy website)
5. Clone the Comp353Project repository to your local computer
6. To copy files from local machine to www workspace
  - Open a new terminal from the local machine
  - To copy the whole directory to work space: scp -r "C:\example_path\CFP_353" netname@login.encs.concordia.ca:/groups/n/nv_comp353_2
  - To copy the whole directory to web space: scp -r "C:\example_path\CFP_353" netname@login.encs.concordia.ca:/www/groups/n/nv_comp353_2
  - To copy individual files in a folder without copying the folder itself: scp -r "C:\example_path\CFP\*" netname@login.encs.concordia.ca:/www/groups/n/nv_comp353_2
  - Enter ENCS password to continue
7. To enter SQL workspace: mysql -h nvc353.encs.concordia.ca -u nvc353_2 -p nvc353_2
  - Use group account information to log in, as indicated in an above section
  - Use SQL code in the file “fulldatabase.sql” to create and populate tables
  - Use command “exit” to exit the SQL workspace
8. To view the deployed webpage, open a browser and enter: https://nvc353.encs.concordia.ca/
  - This will show the code in the www workspace

## Changes Made After Demo
* Added encrypted passwords
* Added ability for users to choose their role (regular member or author) at signup
