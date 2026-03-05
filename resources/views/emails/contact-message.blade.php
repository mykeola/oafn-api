<x-mail::message>
# New Inquiry from the OAFN Website

**Name:** {{ $data['name'] }}  
**Email:** {{ $data['email'] }}  
**Subject:** {{ $data['subject'] }}

**Message:** {{ $data['message'] }}

<x-mail::button :url="'mailto:'.$data['email']">
Reply to {{ $data['name'] }}
</x-mail::button>

Thanks,<br>
OAFN System
</x-mail::message>