<?php

namespace Database\Seeders;

use HMS\Entities\ContentBlock;
use HMS\Entities\ContentBlockType;
use HMS\Repositories\ContentBlockRepository;
use Illuminate\Database\Seeder;

class ContentBlockSeeder extends Seeder
{
    /**
     * The Page type ContentBlocks and there default content.
     *
     * @var array
     */
    protected $pageBlocks = [
        [
            'view' => 'pages.contactUs',
            'block' => 'main',
            'content' => "<h2>Ways to get in touch</h2>\r\n  <p>\r\n    Unlike a regular business we do not have any permanent staff, everything is done by regular members of the space just volunteering there time.<br>\r\n    Below is a lists various of ways of getting in touch with us.\r\n  </p>\r\n  <dl>\r\n    <dt><a href=\"https://groups.google.com/group/nottinghack?hl=en\" target=\"_blank\">Google Groups</a></dt>\r\n    <dd>Community mailing list for ...</dd>\r\n\r\n    <dt><a href=\"http://slack.nottinghack.org.uk/\" target=\"_blank\">Slack</a></dt>\r\n    <dd>Team Slack for ...</dd>\r\n\r\n    <dt><a href=\"mailto:membership@nottinghack.org.uk\" target=\"_blank\">Membership Team Email</a></dt>\r\n    <dd>Email to the membership team for ...</dd>\r\n\r\n    <dt><a href=\"mailto:trustees@nottinghack.org.uk\" target=\"_blank\">Trustees Email</a></dt>\r\n    <dd>Email the trustees</dd>\r\n  </ul>",
        ],
        [
            'view' => 'pages.privacy_and_terms',
            'block' => 'main',
            'content' => "<p>\r\n  Lots of words\r\n</p>",
        ],
        [
            'view' => 'pages.cookie_policy',
            'block' => 'main',
            'content' => "<p>\r\n  Lots of words\r\n</p>",
        ],
        [
            'view' => 'pages.awaitingApproval',
            'block' => 'main',
            'content' => "<p>Your membership details are awaiting approval from our Membership Team.</p>\n<p>They'll be giving your information a quick check, and if all is well they'll move your membership on to the next stage.</p>\n<p>If there are any queries, they will send you an email with more information.</p>\n<p>This normally takes no more than 48 hours.</p>",
        ],
        [
            'view' => 'pages.awaitingPayment',
            'block' => 'main',
            'content' => "<p>\r\n  Your membership details have been approved and we are now waiting on you to setup your membership payments and for the first payment to show up in our account. If you have further questions, please talk to the Membership Team.\r\n</p>",
        ],
        [
            'view' => 'pages.donate',
            'block' => 'main',
            'content' => '',
        ],
        [
            'view' => 'pages.registrationComplete',
            'block' => 'main',
            'content' => "<h4>\r\n  Thank you for registering with Nottingham Hackspace. Here are the next steps.\r\n</h4>\r\n<p>\r\n  You will have just received an email with a link to verify you email address. Please check your in-box and give the link a quick click.\r\n</p>\r\n<p>\r\n  Now you have filled in your details, our membership admins will be notified. They'll give your information a quick check, and if all is well they'll move your membership on to the next stage. If there is an issue, they will send you an email with details of what needs correcting.\r\n</p>\r\n<p>\r\n  Once it's all checked and accounted for, you will get the Nottingham Hackspace bank details, as well as a unique payment reference for your account.<br>\r\n  Use these details to set up a standing order for your membership fee.<br>\r\n  The reference must be used exactly as is when setting up your standing order for our automated systems to recognise your membership payments.\r\n</p>\r\n<p>\r\n  Membership is pay-what-it's-worth-to-you on a monthly basis, and you can always change the amount you're paying if you find yourself using the space more or less than you first thought.\r\n</p>\r\n<p>\r\n  When your standing order is set up and your first payment is made, even if the money leaves your account, payments are not instant between all banks and records don't update immediately, so it may take 3 to 4 days before it's visible in the hackspace account. Our automated system checks our account at midnight on weekdays.<br>\r\n  When your payment does show, you'll receive an email confirming membership, you'll get the door codes and an invitation to collect your RFID card at a Wednesday Open Hack Night.<br>\r\n  Once you've collected your card, you are free to visit at any time, twenty four hours a day.\r\n</p>\r\n<hr>\r\n<h4>A few important details:</h4>\r\n<p>\r\n  Nottingham Hackspace is incorporated as a non-profit company, registration number 07766826.<br>\r\n  Everyone who works on stuff for the hackspace is a volunteer; the hackspace has no staff, just members.<br>\r\n  So far, it has also been entirely funded and is self-sustaining through members contributions rather than grants.\r\n</p>",
        ],
        [
            'view' => 'home',
            'block' => 'welcome',
            'content' => '',
        ],
        [
            'view' => 'welcome',
            'block' => 'main',
            'content' => "<h2>What is Nottinghack?</h2>\r\n<p>Nottinghack is a Nottingham based group for hackers, makers and crafty creatives!</p>\r\n<p>Hacking is NOT to be confused with network hacking, identity theft and computer virus propagation, etc. Nottinghack does not condone anything illegal; hardware Hacking is a creative, educational hobby!</p>\r\n<p>Who is it for? If you like to build, make &amp; learn it’s for you. You’ll probably be interested in learning about and sharing knowledge of electronics, crafts, robotics, DIY, hardware hacking, photography, computing, reverse engineering, prototyping, film making, animation, building RC vehicles and other creative challenges and projects.</p>\r\n<p>You’ll be looking for a group who can share tools, techniques and time; pool resources for bigger projects, get funding, discounts on kits and components and start classes, all in a safe friendly environment!</p>\r\n<p><a href=\"http://nottinghack.org.uk/?page_id=10\" target=\"_blank\">Read more...</a></p>\r\n\r\n<h2>What is HMS?</h2>\r\n<p>HMS (Hackspace Management System) is a program designed to help keep track of members, it's a bit basic at the moment, but we have big plans for it. It's current main goal is to make new member registration easier.</p>\r\n\r\n<h2>Interested in Nottingham Hackspace?</h2>\r\n<p>Excellent! Have you had a tour yet? If not come down to one of our open hack-nights (every Wednesday from 6:30pm at the address below). Already in the building? Look for the human near <a href=\"http://www.flickr.com/photos/nottinghack/7048461835/\" target=\"_blank\">Ein the duck</a>, they'll be able to help you.</p>\r\n<p>You may also want to follow Nottingham Hackspace on your choice of social network: <a href=\"http://twitter.com/#!/hsnotts\" target=\"_blank\">Twitter</a>, <a href=\"http://groups.google.com/group/nottinghack\" target=\"_blank\">Google Group</a>, <a href=\"http://www.flickr.com/photos/nottinghack\" target=\"_blank\">Flickr</a>, <a href=\"http://www.youtube.com/user/nottinghack\" target=\"_blank\">YouTube</a>, or <a href=\"http://www.facebook.com/pages/NottingHack/106946729335123\" target=\"_blank\">Facebook</a>.</p>\r\n<p>We also have a <a href=\"http://nottinghack.org.uk/blog\" target=\"_blank\">Blog</a>.</p>",
        ],
        [
            'view' => 'auth.register',
            'block' => 'user',
            'content' => '<p>Thank you for showing your interest in becoming a member of Nottingham Hackspace, please fill in the fields below to create your account. Once submitted your details will be reviewed by a member of our Membership Team (this normally takes less than 24 hours). Once reviewed you will be emailed details on the next step to becoming a member.</p>',
        ],
        [
            'view' => 'auth.register',
            'block' => 'profile',
            'content' => "<p>Nottingham Hackspace is an incorporated non-profit, run entirely by members. As such, we have to maintain a membership register under the Companies Act 2006. Any information you provide won't be used for anything other than hackspace business, and certainly won't be passed on or sold to any third parties.</p>",
        ],
        [
            'view' => 'banking.transactions.index',
            'block' => 'details',
            'content' => "<p>These are the details needed to start or change your standing order with the Hackspace.</p>\r\n<p>To set up your standing order, you need our account number, sort code, and reference code.  In order for your membership to start, these all need to be correct in your standing order - especially your reference code.</p>",
        ],
        [
            'view' => 'banking.transactions.index',
            'block' => 'transactions',
            'content' => "<p>These are the transactions we have received from you.</p>\r\n<p>If a transaction has not appeared, please check with your bank that you have entered in the right account number, sort code, and reference code.  <strong>We cannot automatically match your transactions with your HMS account unless you use the correct reference code.</strong></p>",
        ],
        [
            'view' => 'gatekeeper.have_left',
            'block' => 'card',
            'content' => 'Thank you for confirming you have left the space.',
        ],
        [
            'view' => 'gatekeeper.space_access',
            'block' => 'temporaryAccess',
            'content' => "<p>Stay informed, find the latest information <a href=\"https://wiki.nottinghack.org.uk/wiki/Coronavirus_guidelines\">on the wiki.</a></p>\r\n<p>\r\n  Please note that the <strong>22nd March - 2nd April</strong> we expect the new Hackspace toilets to be installed. This means no Hackspace toilet use.<br>\r\n  There are some available in the main Roden House corridors, but if you feel these are inadequate or not suitable please do not book during this time.\r\n</p>",
        ],
        [
            'view' => 'governance.proxies.designate',
            'block' => 'main',
            'content' => "<p>\r\n  Another member has ask you to represent them at an upcoming Meeting by acting as their Proxy.<br>\r\n  Before accepting be sure you will be at the meeting yourself.<br>\r\n  If the meeting will include items to vote on make sure to talk over your opinions and how you wish your proxy votes to be cast.<br>\r\n  Most votes, including Resolutions to change the Constitution, are asked as a Yes/No/Abstain decision.\r\n</p>",
        ],
        [
            'view' => 'governance.voting.index',
            'block' => 'main',
            'content' => "<p>\r\n  On this page you can see your current calculated status and also state a voting preference<br>\r\n  There are many ways in which your status can automatically change between Voting and Non-Voting, even with a stated preference.<br>\r\n  <strong>Voting & Non-voting member</strong> status is a complicated subject for more information please read up about it on the wiki.<br>\r\n  <a href=\"https://wiki.nottinghack.org.uk/wiki/Voting_%26_Non-voting_member\" target=\"_blank\">Wiki: Voting & Non-voting member</a><br>\r\n</p>",
        ],
        [
            'view' => 'members.project.index',
            'block' => 'main',
            'content' => "<p>It is important that all projects left at the hackspace display a Do-Not-Hack label. This is so we know who it belongs to and that it is being actively worked on.</p>\r\n\r\n<p>Please use the Add New Project button to start your project. From there, you can fill out the details of your project.</p>\r\n\r\n<p>Once you've added details of your project you can then print Do-Not-Hack labels for it. Please note: you must be in the hackspace and connected to the hackpace WiFi in order to print off a label.</p>\r\n\r\n<p>Please manually update the date on the label as/when you work on the project. This is so others can see it is an active project and has not been abandoned. Abandonded projects may be disposed of, but the label should allow us to contact you first if this should become necessary.</p>\r\n\r\n<p>When you have completed your project, please click the Mark Complete button.</p>\r\n\r\n<p>If you need to resume your project and don't want to start it as a new project, you can restart it by clicking Resume Project.</p>",
        ],
        [
            'view' => 'snackspace.transaction.index',
            'block' => 'acceptors',
            'content' => "<p>\r\n  Please use the note or coin acceptors located in the first floor members box room to add money to your Snackspace account.\r\n</p>",
        ],
        [
            'view' => 'team.how_to_join',
            'block' => 'main',
            'content' => "<p>If you would like to join a team, the first step is to join Slack which you can do at <a href=\"http://slack.nottinghack.org.uk\" target=\"_blank\">slack.nottinghack.org.uk</a></p>\r\n\r\n<p>Once you're on Slack, add yourself to the channels that are of interest, then post a message announcing yourself and offering to help.</p>\r\n\r\n<p>There is also more information about the teams on our <a href=\"https://wiki.nottinghack.org.uk/wiki/Teams\" target=\"_blank\">Teams wiki page</a>.\r\n\r\n<p>Once you've made contact with the team and are happy you do wish to join, let the trustees know and they will officially add you to the team and its email group.</p>\r\n</p>",
        ],
        [
            'view' => 'tools.booking.index',
            'block' => 'directions',
            'content' => "<p>To add a booking, select and drag on the calendar below.</p>\r\n<p>To re-schedule the booking, click and move the booking to a new time.</p>\r\n<p>To cancel a booking, click on the booking then confirm cancellation.</p>",
        ],
        [
            'view' => 'tools.tool.index',
            'block' => 'main',
            'content' => '',
        ],
        [
            'view' => 'user.show',
            'block' => 'main',
            'content' => "<p>The Hackspace only uses these details to get in touch with you if needed, or if we are legally mandated to pass them on.</p>\r\n<p>We highly recommend you keep your details updated, especially your email address, as this is our main method of communication, including when door codes are changed and other important information.</p>",
        ],
        [
            'view' => 'logo',
            'block' => 'svg',
            'content' => '<svg version="1.1" x="0px" y="0px" width="75" height="75" viewBox="0 0 220 220" enable-background="new 0 0 223.489 220.489" id="logo" style="fill: #195905;">
            <path id="logo-path" d="m 187.42396,32.576354 c -42.87821,-42.874396 -112.393767,-42.874396 -155.264347,0 -42.879484,42.878211 -42.879484,112.391236 0,155.266896 42.87058,42.87567 112.389957,42.87567 155.264347,0 42.87567,-42.87566 42.87567,-112.388685 0,-155.266896 z m -34.95429,114.891786 -25.04366,-25.03984 7.87686,-7.87687 -4.16546,-4.1642 -21.17074,21.17201 4.16037,4.16801 8.15287,-8.15668 25.05002,25.04113 -37.53878,37.53878 -25.046204,-25.04239 4.272304,-4.26849 -29.852708,-29.85653 -4.277392,4.27358 -25.039847,-25.04366 37.540057,-37.540065 25.041119,25.041119 -8.157951,8.155416 5.127019,5.12575 21.177093,-21.17329 -5.12448,-5.125747 -7.881947,7.880677 -25.042386,-25.043663 37.266593,-37.260239 25.0373,25.041119 -4.26721,4.273576 29.85144,29.853979 4.27485,-4.273576 25.04111,25.044944 z"></path>
          </svg>',
        ],
        [
            'view' => 'phones_logo',
            'block' => 'svg',
            'content' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 55 20" width="180px"><g transform="translate(-5.277 -8.044)"><circle cx="15.233" cy="18" r="9.233" style="opacity:1;fill:none;stroke:#730ab4;stroke-width:1.44602;stroke-linejoin:round;stroke-opacity:1"/><path d="M10.292 21.081V14.92h1.212q.328.513 1.333 2.07l1.224 1.892.215.328.219.324q-.03-1.443-.03-1.497V14.92h1.04v6.162h-1.23l-2.78-4.332-.202-.333q.034 1.11.034 1.56v3.105zm7.728 0v-5.25h-1.796v-.912h4.728v.912h-1.788v5.25z" style="fill:#760bb8"/><path d="M26.81 16.926v-4.372h.854l1.853 2.882h.003l-.003-.476v-2.406h.843v4.372h-.739l-1.972-2.974h-.003l.003.468v2.506zm5.65.07q-.714 0-1.187-.476-.473-.48-.473-1.194t.473-1.19q.473-.48 1.187-.48.712 0 1.188.48.476.479.476 1.19 0 .715-.476 1.194-.476.476-1.188.476m0-.735q.364 0 .626-.26.263-.26.263-.675 0-.418-.263-.674-.262-.257-.626-.257-.366 0-.625.26-.257.256-.257.671t.257.675q.26.26.625.26m3.157.735q-.409 0-.662-.229-.25-.232-.25-.726v-3.108h.803v3.02q0 .21.085.295.086.086.235.086.089 0 .18-.015.092-.019.205-.061v.622q-.153.058-.3.086-.143.03-.296.03m1.942 0q-.409 0-.662-.229-.25-.232-.25-.726v-3.108h.802v3.02q0 .21.086.295.085.086.235.086.088 0 .18-.015.092-.019.205-.061v.622q-.153.058-.3.086-.143.03-.296.03m-3.322-2.598v-.671h.907v.671zm2.81 0v-.671h1.105v.671zm-1.933 0v-.671H37.1v.671zm3.447 2.528v-3.2h.806v3.2zm.403-3.56q-.205 0-.348-.143-.144-.144-.144-.348 0-.205.144-.342.146-.138.348-.138.21 0 .35.138.141.137.141.342 0 .204-.14.348-.14.143-.351.143m.97 3.56v-3.2h.785v.59l-.094-.12h.091q.153-.24.428-.39.274-.15.604-.15.528 0 .828.32.302.321.302.883v2.067h-.806v-1.884q0-.311-.15-.494t-.47-.183q-.3 0-.507.213-.204.211-.204.547v1.801zm4.92 1.255q-.553 0-.904-.208-.349-.204-.611-.683l.68-.3q.132.25.33.391.202.144.477.144.388 0 .604-.238.217-.239.217-.636v-.24h-.01q-.103.158-.35.31-.248.15-.596.15-.653 0-1.056-.427-.4-.43-.4-1.148 0-.733.4-1.179.4-.445 1.038-.445.376 0 .629.146.253.147.366.327h.156l-.143.098v-.51h.754v2.68q0 .855-.391 1.31-.39.458-1.19.458m0-1.99q.36 0 .585-.242.226-.244.226-.653 0-.425-.226-.666-.225-.24-.583-.24-.36 0-.583.234-.22.235-.22.669 0 .433.223.665.226.232.577.232m2.121.735v-4.372h.785v1.643h.006q.147-.241.418-.391.272-.15.605-.15.528 0 .827.324.302.32.302.86v2.086h-.806v-1.884q0-.308-.15-.494-.149-.186-.466-.186-.296 0-.507.216-.208.214-.208.55v1.798zm4.443.07q-.501 0-.828-.274-.323-.275-.323-.73 0-.48.36-.757.363-.281.95-.281.228 0 .424.04t.37.11v-.196q0-.287-.172-.449-.17-.162-.464-.162-.241 0-.443.107-.198.107-.387.327l-.535-.41q.312-.353.663-.506.351-.156.803-.156.617 0 .99.32.372.322.372.892v2.055h-.803v-.632l.146.186h-.146q-.156.25-.406.385-.248.131-.571.131m.186-.607q.323 0 .543-.217.223-.217.223-.528v-.015q-.131-.083-.302-.132-.168-.048-.357-.048-.309 0-.486.128-.177.125-.177.354 0 .214.15.336t.406.122m3.56.607q-.715 0-1.163-.46-.45-.465-.45-1.213t.453-1.206 1.166-.458q.516 0 .88.242.366.24.552.723l-.678.269q-.11-.26-.3-.391-.185-.134-.439-.134-.37 0-.614.26-.244.259-.244.695 0 .437.244.7.245.262.614.262.26 0 .452-.143.195-.144.296-.403l.681.262q-.168.483-.55.739-.378.256-.9.256m2.302-.738.012-.916 1.463-1.615h.983zm-.51.668v-4.372h.8v4.372zm2.094 0-1.013-1.606.537-.595L60 16.926z" style="fill:#760bb8;stroke-width:.463623" transform="translate(0 -.07)"/><path d="M27.966 22.553V18.56h.883v3.993zm-1.157-3.569v-.803h3.194v.803zm4.445 3.636q-.726 0-1.181-.467-.452-.467-.452-1.2 0-.72.452-1.193t1.151-.474q.653 0 1.09.44.44.437.44 1.172 0 .089-.007.165-.006.077-.018.165h-2.708v-.62h1.997q-.025-.28-.244-.473-.22-.192-.54-.192-.389 0-.63.278-.241.277-.241.738 0 .477.26.755.259.277.671.277.284 0 .492-.13.21-.132.354-.4l.562.305q-.22.415-.58.635t-.868.22m1.866-.067v-4.372h.806v4.372zm2.812.067q-.727 0-1.182-.467-.452-.467-.452-1.2 0-.72.452-1.193t1.151-.474q.654 0 1.09.44.44.437.44 1.172 0 .089-.006.165t-.018.165h-2.709v-.62h1.997q-.024-.28-.244-.473t-.54-.192q-.388 0-.63.278-.24.277-.24.738 0 .477.259.755.26.277.672.277.284 0 .491-.13.21-.132.354-.4l.562.305q-.22.415-.58.635t-.867.22m3.355.003q-.714 0-1.163-.46-.449-.465-.449-1.213t.452-1.206 1.166-.458q.516 0 .88.242.366.24.552.723l-.677.269q-.11-.26-.3-.39-.186-.135-.44-.135-.369 0-.613.26-.244.259-.244.695 0 .437.244.7t.614.262q.26 0 .452-.143.195-.144.296-.403l.68.262q-.167.483-.549.739-.379.256-.9.256m3.292 0q-.715 0-1.188-.476-.473-.48-.473-1.194t.473-1.19q.473-.48 1.188-.48.711 0 1.187.48.477.479.477 1.19 0 .715-.477 1.194-.476.476-1.187.476m0-.735q.363 0 .626-.26.262-.26.262-.675 0-.418-.262-.674-.263-.257-.626-.257-.367 0-.626.26-.257.256-.257.671t.257.675q.26.26.626.26m2.04.665v-3.2h.78v.568l-.079-.097h.086q.143-.245.403-.391.26-.15.601-.15t.608.177q.269.174.357.446.193-.311.467-.467.278-.156.614-.156.516 0 .81.318.295.317.295.843v2.11h-.806v-1.882q0-.326-.146-.503-.147-.177-.419-.177-.28 0-.491.213-.208.214-.208.56v1.788h-.803v-1.877q0-.318-.146-.501-.147-.186-.425-.186-.28 0-.488.216-.205.214-.205.556v1.792zm6.66 1.189v-4.357h.33v.843l-.1-.07.079.003q.125-.373.445-.602t.757-.229q.611 0 1.011.452.4.449.4 1.188-.003.745-.406 1.194-.4.445-1.014.445-.409 0-.739-.216-.326-.22-.445-.584l.024-.058v1.991zm1.444-1.46q.498 0 .81-.348.314-.348.314-.964 0-.626-.32-.971-.318-.345-.804-.345-.488 0-.806.372-.314.373-.314.947 0 .586.317.95.32.36.803.36m1.982.27V18.18h.342v4.372zm2.357.057q-.669 0-1.09-.452-.421-.455-.421-1.193 0-.74.427-1.188.427-.449 1.09-.449.47 0 .806.223t.5.65l-.32.132q-.137-.336-.394-.507-.253-.174-.595-.174-.5 0-.834.357-.33.357-.33.956 0 .595.33.958.33.364.834.364.348 0 .607-.187.26-.186.4-.528l.321.134q-.153.434-.507.67-.35.234-.824.234" style="fill:#760bb8" transform="translate(0 -.07)"/></g></svg>',
        ],
    ];

    /**
     * The Email type ContentBlocks and there default content.
     *
     * @var array
     */
    protected $emailBlocks = [
        [
            'view' => 'emails.interestRegistered',
            'block' => 'main',
            'content' => "After setting up login details, you'll be asked to fill in some more information about yourself, namely your address and a contact phone number. Don't worry, we won't share this information with anyone, unless legally obliged to do so.\r\n\r\nOnce you've submitted the information we need, one of our member admins will be notified. They'll give your information a quick check, and if all is well they'll move your membership on to the next stage. This is the part where you get the Nottingham Hackspace bank details, as well as a unique payment reference code for your account. It is very important you include this reference on your payments. \r\n\r\nUse these details to set up a bank standing order for your membership fee. Membership is pay-what-it's-worth-to-you on a monthly basis, and you can always change the amount you're paying if you find yourself using the space more or less than you first thought.\r\n\r\nWhen your standing order is set up and your first payment is made, even if the money leaves your account, payments are not instant between all banks and records don't update immediately, so it may take 3 to 4 days before it's visible in the hackspace account. Our automated system checks our account at midnight on weekdays. When your payment does show, you'll receive an email confirming membership, you'll get the door codes and an invitation to collect your RFID card at a Wednesday Open Hack Night. Once you've collected your card, you are free to visit at any time, twenty four hours a day.\r\n\r\nA few important details: Nottingham Hackspace is incorporated as a non-profit company, registration number 07766826. Everyone who works on stuff for the hackspace is a volunteer; the hackspace has no staff, just members. So far, it has also been entirely funded and is self-sustaining through members contributions rather than grants.\r\n\r\nPlease do consider volunteering. We are always looking for help.",
        ],
        [
            'view' => 'emails.gatekeeper.booking_approved',
            'block' => 'additional',
            'content' => "You must leave and swipe out of the Hackspace before the end time of your booking. You must swipe your RFID card on an exit door (this is any door, except the door at the top of the spiral staircase. This door is only an “in” door.  \r\nPlease ensure that you wipe all surfaces you have been in contact with before you leave.",
        ],
        [
            'view' => 'emails.gatekeeper.booking_approved_automatically',
            'block' => 'additional',
            'content' => "You must leave and swipe out of the Hackspace before the end time of your booking. You must swipe your RFID card on an exit door (this is any door, except the door at the top of the spiral staircase. This door is only an “in” door.  \r\nPlease ensure that you wipe all surfaces you have been in contact with before you leave.",
        ],
        [
            'view' => 'emails.gatekeeper.booking_cancelled_with_reason',
            'block' => 'additional',
            'content' => '',
        ],
        [
            'view' => 'emails.gatekeeper.booking_ended',
            'block' => 'additional',
            'content' => "You must leave and swipe out of the Hackspace before the end time of your booking. You must swipe your RFID card on an exit door (this is any door, except the door at the top of the spiral staircase. This door is only an “in” door.  \r\nPlease ensure that you wipe all surfaces you have been in contact with before you leave.",
        ],
        [
            'view' => 'emails.gatekeeper.booking_made',
            'block' => 'additional',
            'content' => '',
        ],
        [
            'view' => 'emails.gatekeeper.booking_rejected',
            'block' => 'additional',
            'content' => '',
        ],
        [
            'view' => 'emails.membership.approved',
            'block' => 'main',
            'content' => "Your details have now been approved by the Membership Team.\r\n\r\nThe next step in setting up your hackspace membership is for you to set up a bank standing order to Nottingham Hackspace using the details below.\r\n\r\nAs explained on your tour around the Hackspace, we have a \"Pay what you think the space is worth to you\" system. We are entirely member funded and rely almost exclusively on membership contributions to keep the Hackspace open.  \r\nWe recommend, if you are planning on using the space semi-regularly, that £15 is a fair monthly membership contribution.\r\n\r\nFrom time to time all membership contributions will be reviewed and members may be asked to increase their contribution.  \r\nRead more about the rules governing membership here: [Membership of the Hackspace](https://rules.nottinghack.org.uk/en/latest/membership-of-the-hackspace.html)",
        ],
        [
            'view' => 'emails.membership.approved',
            'block' => 'additional',
            'content' => "Once we've received your first payment (which may take 3-4 days to show up in our account after it leaves yours), we'll send an email confirming membership. You can then collect your RFID card at a Wednesday Open Hack Night. You will then have 24 hour access to the space.",
        ],
        [
            'view' => 'emails.membership.eighteenCongratulations',
            'block' => 'additional',
            'content' => '',
        ],
        [
            'view' => 'emails.membership.membershipComplete',
            'block' => 'main',
            'content' => "Thanks for becoming a member of Nottingham Hackspace. Here are all of the remaining details you need, though there's one last step before you'll have full 24 hour access.\r\n\r\nGatekeeper is our RFID entry system for which you need a suitable card set up, which we provide. Visit on a Wednesday Open Hack Night and ask people to point you to one of the membership team, or please contact membership@nottinghack.org.uk if you are unable to attend one.",
        ],
        [
            'view' => 'emails.membership.membershipMayBeRevoked',
            'block' => 'main',
            'content' => 'We have not seen a membership payment from you recently. If we do not see one soon your membership to Nottingham Hackspace will be revoked.',
        ],
        [
            'view' => 'emails.membership.membershipMayBeRevoked',
            'block' => 'additional',
            'content' => 'If you no longer wish to be a member and have intentionally cancelled your standing order we are sorry to see you go, but would like to thank you for being a member and supporting the hackspace. Your membership will end in a couple of weeks time. Before your membership finally ends please ensure you remove any projects or materials you may have at the hackspace.',
        ],
        [
            'view' => 'emails.membership.membershipReinstated',
            'block' => 'main',
            'content' => "Thanks for reinstating your membership of Nottingham Hackspace. Here is a reminder of some details you might need.\r\n\r\nGatekeeper is our RFID entry system for which you need a suitable card set up, which we provide. If you aren't sure if your former RFID card will work, or if you need a new one, please visit on the next open hack night and ask people to point you to one of the membership team, or please contact membership@nottinghack.org.uk if you are unable to attend one. It will be £1 for a new RFID card.",
        ],
        [
            'view' => 'emails.membership.membershipRevoked',
            'block' => 'main',
            'content' => 'We are sorry to see you go, but as you have not made a payment recently your Nottingham Hackspace membership has been revoked and your access to the space has been suspended.',
        ],
        [
            'view' => 'emails.snackspace.current_member_debt',
            'block' => 'additional',
            'content' => "For the first eight years of Nottingham Hackspace, we allowed members up to £20 credit. However in 2019, this became unsustainable when the combined debt of all members, current and former, surpassed £2,500.\r\n\r\nIn July 2019, that credit limit was reduced to zero.",
        ],
        [
            'view' => 'emails.snackspace.ex_member_debt',
            'block' => 'additional',
            'content' => 'For the first eight years of Nottingham Hackspace, we allowed members up to £20 credit. However in 2019, this became unsustainable when the combined debt of all members, current and former, surpassed £2,500.',
        ],
        [
            'view' => 'emails.teams.reminder',
            'block' => 'main',
            'content' => "Please note this is your reminder that in one week we will have the monthly Member's Meeting.\r\n\r\nIf you believe your team has anything to report back over the past 4 weeks, please let us know by the SUNDAY before the Member's Meeting. The Member's Meeting is always the first Wednesday of the month.\r\n\r\nIf we do not hear from you with a round up, there won't be time to discuss any news at the meeting so it will have to be delayed until the month after.\r\n\r\nIf you've got any questions, please do email us at <trustees@nottinghack.org.uk>, or reply to this email.",
        ],
        [
            'view' => 'emails.membership.membershipUnderPaid',
            'block' => 'main',
            'content' => '',
        ],
        [
            'view' => 'emails.membership.membershipMayBeRevokedDueToUnderPayment',
            'block' => 'main',
            'content' => 'Your membership is at risk of ending due to recent payments being below the minimum, unless a suitable payment is received soon.',
        ],
        [
            'view' => 'emails.membership.membershipMayBeRevokedDueToUnderPayment',
            'block' => 'additional',
            'content' => 'If you\'ve reduced your monthly contribution with the intention of ending your membership, but still want to support the space, we are thankful for your support! Your membership will end in a couple of weeks time. Please ensure you remove any projects or materials from the hackspace before this time.',
        ],
        [
            'view' => 'emails.membership.membershipRevokedDueToUnderPayment',
            'block' => 'main',
            'content' => 'We are sorry to see you go, but as your recent payments where below the minimum amount your Nottingham Hackspace membership has been revoked and your access to the space has been suspended.',
        ],
        [
            'view' => 'emails.membership.membershipExUnderPaid',
            'block' => 'main',
            'content' => '',
        ],
        [
            'view' => 'emails.membership.retention',
            'block' => 'main',
            'content' => '',
        ],
        [
            'view' => 'emails.project.tort',
            'block' => 'main',
            'content' => 'The following project is believed to be abandoned and may be disposed of if not collected soon.',
        ],
        [
            'view' => 'emails.project.tort',
            'block' => 'additional',
            'content' => 'Should you wish to collect these items at any point, you can do so by getting in touch with a trustee. If you\'re not a current member, they can let you into Nottingham hackspace. A friend can also collect your items for you if you wish - please inform us by email that you are happy for someone else to collect the items.',
        ],
    ];

    /**
     * @var ContentBlockRepository
     */
    protected $contentBlockRepository;

    /**
     * Create a new TableSeeder instance.
     *
     * @param ContentBlockRepository $contentBlockRepository
     */
    public function __construct(ContentBlockRepository $contentBlockRepository)
    {
        $this->contentBlockRepository = $contentBlockRepository;
    }

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->pageBlocks as $blockDetails) {
            if (! $this->contentBlockRepository->has($blockDetails['view'], $blockDetails['block'])) {
                $contentBlock = new ContentBlock;

                $contentBlock->setType(ContentBlockType::PAGE);
                $contentBlock->setView($blockDetails['view']);
                $contentBlock->setBlock($blockDetails['block']);
                $contentBlock->setContent($blockDetails['content']);

                $this->contentBlockRepository->save($contentBlock);

                $this->command->info('Added page block: ' . $blockDetails['view'] . ':' . $blockDetails['block']);
            }
        }

        foreach ($this->emailBlocks as $blockDetails) {
            if (! $this->contentBlockRepository->has($blockDetails['view'], $blockDetails['block'])) {
                $contentBlock = new ContentBlock;

                $contentBlock->setType(ContentBlockType::EMAIL);
                $contentBlock->setView($blockDetails['view']);
                $contentBlock->setBlock($blockDetails['block']);
                $contentBlock->setContent($blockDetails['content']);

                $this->contentBlockRepository->save($contentBlock);

                $this->command->info('Added email block: ' . $blockDetails['view'] . ':' . $blockDetails['block']);
            }
        }
    }
}
