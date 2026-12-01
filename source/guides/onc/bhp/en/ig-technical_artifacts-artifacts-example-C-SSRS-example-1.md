# package:fhir.onc.bhp@0.2.0 | example-C-SSRS-example-1 - FHIR R4

## Example QuestionnaireResponse: C-SSRS-example

{

"
resourceType
"
: 
"
QuestionnaireResponse
"
,

"
id
"
: 
"
C-SSRS-example-1
"
,

"
meta
"
: 
{

"
profile
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0
"

]

}
,

"
questionnaire
"
: 
"
https://www.cms.gov/files/document/cssrs-screen-version-instrument.pdf
"
,

"
status
"
: 
"
completed
"
,

"
subject
"
: 
{

"
reference
"
: 
"
Patient/bh-patient-example
"
,

"
display
"
: 
"
James Wolff
"

}
,

"
authored
"
: 
"
2024-02-01T20:50:32.718Z
"
,

"
author
"
: 
{

"
reference
"
: 
"
Practitioner/ed-physician-example-1
"

}
,

"
item
"
: 
[

{

"
linkId
"
: 
"
/93246-7
"
,

"
text
"
: 
"
Have you wished you were dead or wished you could go to sleep and not wake up?
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LA32-8
"
,

"
display
"
: 
"
No
"

}

}

]

}
,

{

"
linkId
"
: 
"
/93247-5
"
,

"
text
"
: 
"
Have you actually had any thoughts of killing yourself?
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LA32-8
"
,

"
display
"
: 
"
No
"

}

}

]

}
,

{

"
linkId
"
: 
"
/93248-3
"
,

"
text
"
: 
"
Have you been thinking about how you might do this?
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LA32-8
"
,

"
display
"
: 
"
No
"

}

}

]

}
,

{

"
linkId
"
: 
"
/93249-1
"
,

"
text
"
: 
"
Have you had these thoughts and had some intention of acting on them?
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LA32-8
"
,

"
display
"
: 
"
No
"

}

}

]

}
,

{

"
linkId
"
: 
"
/93250-9
"
,

"
text
"
: 
"
Have you started to work out or worked out the details of how to kill yourself? Do you intend to carry out this plan?
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LA32-8
"
,

"
display
"
: 
"
No
"

}

}

]

}
,

{

"
linkId
"
: 
"
/93267-3
"
,

"
text
"
: 
"
Have you ever done anything, started to do anything, or prepared to do anything to end your life?
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LA32-8
"
,

"
display
"
: 
"
No
"

}

}

]

}
,

{

"
linkId
"
: 
"
/93269-9
"
,

"
text
"
: 
"
Was this within the past 3 months?
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LA32-8
"
,

"
display
"
: 
"
No
"

}

}

]

}
,

{

"
linkId
"
: 
"
/93374-7
"
,

"
text
"
: 
"
Suicide risk level
"
,

"
answer
"
: 
[

{

"
valueCoding
"
: 
{

"
system
"
: 
"
http://loinc.org
"
,

"
code
"
: 
"
LA9194-7
"
,

"
display
"
: 
"
Low
"

}

}

]

}

]

}

<
QuestionnaireResponse
xmlns
=
"
http://hl7.org/fhir
"
>

<
id
value
=
"
C-SSRS-example-1
"
 />

<
meta
>

<
profile
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0
"
 />

</
meta
>

<
questionnaire
value
=
"
https://www.cms.gov/files/document/cssrs-screen-version-instrument.pdf
"
 />

<
status
value
=
"
completed
"
 />

<
subject
>

<
reference
value
=
"
Patient/bh-patient-example
"
 />

<
display
value
=
"
James Wolff
"
 />

</
subject
>

<
authored
value
=
"
2024-02-01T20:50:32.718Z
"
 />

<
author
>

<
reference
value
=
"
Practitioner/ed-physician-example-1
"
 />

</
author
>

<
item
>

<
linkId
value
=
"
/93246-7
"
 />

<
text
value
=
"
Have you wished you were dead or wished you could go to sleep and not wake up?
"
 />

<
answer
>

<
valueCoding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA32-8
"
 />

<
display
value
=
"
No
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/93247-5
"
 />

<
text
value
=
"
Have you actually had any thoughts of killing yourself?
"
 />

<
answer
>

<
valueCoding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA32-8
"
 />

<
display
value
=
"
No
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/93248-3
"
 />

<
text
value
=
"
Have you been thinking about how you might do this?
"
 />

<
answer
>

<
valueCoding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA32-8
"
 />

<
display
value
=
"
No
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/93249-1
"
 />

<
text
value
=
"
Have you had these thoughts and had some intention of acting on them?
"
 />

<
answer
>

<
valueCoding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA32-8
"
 />

<
display
value
=
"
No
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/93250-9
"
 />

<
text
value
=
"
Have you started to work out or worked out the details of how to kill yourself? Do you intend to carry out this plan?
"
 />

<
answer
>

<
valueCoding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA32-8
"
 />

<
display
value
=
"
No
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/93267-3
"
 />

<
text
value
=
"
Have you ever done anything, started to do anything, or prepared to do anything to end your life?
"
 />

<
answer
>

<
valueCoding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA32-8
"
 />

<
display
value
=
"
No
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/93269-9
"
 />

<
text
value
=
"
Was this within the past 3 months?
"
 />

<
answer
>

<
valueCoding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA32-8
"
 />

<
display
value
=
"
No
"
 />

</
valueCoding
>

</
answer
>

</
item
>

<
item
>

<
linkId
value
=
"
/93374-7
"
 />

<
text
value
=
"
Suicide risk level
"
 />

<
answer
>

<
valueCoding
>

<
system
value
=
"
http://loinc.org
"
 />

<
code
value
=
"
LA9194-7
"
 />

<
display
value
=
"
Low
"
 />

</
valueCoding
>

</
answer
>

</
item
>

</
QuestionnaireResponse
>


| | |
| :--- | :--- |
| QuestionnaireResponse.id[0] | C-SSRS-example-1 |
| QuestionnaireResponse.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0 |
| QuestionnaireResponse.questionnaire[0] | https://www.cms.gov/files/document/cssrs-screen-version-instrument.pdf |
| QuestionnaireResponse.status[0] | completed |
| QuestionnaireResponse.subject[0].reference[0] | Patient/bh-patient-example |
| QuestionnaireResponse.subject[0].display[0] | James Wolff |
| QuestionnaireResponse.authored[0] | 2024-02-01T20:50:32.718Z |
| QuestionnaireResponse.author[0].reference[0] | Practitioner/ed-physician-example-1 |
| QuestionnaireResponse.item[0].linkId[0] | /93246-7 |
| QuestionnaireResponse.item[0].text[0] | Have you wished you were dead or wished you could go to sleep and not wake up? |
| QuestionnaireResponse.item[0].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[0].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[0].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[1].linkId[0] | /93247-5 |
| QuestionnaireResponse.item[1].text[0] | Have you actually had any thoughts of killing yourself? |
| QuestionnaireResponse.item[1].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[1].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[1].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[2].linkId[0] | /93248-3 |
| QuestionnaireResponse.item[2].text[0] | Have you been thinking about how you might do this? |
| QuestionnaireResponse.item[2].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[2].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[2].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[3].linkId[0] | /93249-1 |
| QuestionnaireResponse.item[3].text[0] | Have you had these thoughts and had some intention of acting on them? |
| QuestionnaireResponse.item[3].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[3].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[3].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[4].linkId[0] | /93250-9 |
| QuestionnaireResponse.item[4].text[0] | Have you started to work out or worked out the details of how to kill yourself? Do you intend to carry out this plan? |
| QuestionnaireResponse.item[4].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[4].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[4].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[5].linkId[0] | /93267-3 |
| QuestionnaireResponse.item[5].text[0] | Have you ever done anything, started to do anything, or prepared to do anything to end your life? |
| QuestionnaireResponse.item[5].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[5].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[5].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[6].linkId[0] | /93269-9 |
| QuestionnaireResponse.item[6].text[0] | Was this within the past 3 months? |
| QuestionnaireResponse.item[6].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[6].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[6].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[7].linkId[0] | /93374-7 |
| QuestionnaireResponse.item[7].text[0] | Suicide risk level |
| QuestionnaireResponse.item[7].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[7].answer[0].value[0].code[0] | LA9194-7 |
| QuestionnaireResponse.item[7].answer[0].value[0].display[0] | Low |

