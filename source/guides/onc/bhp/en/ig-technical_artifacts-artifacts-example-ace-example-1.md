# package:fhir.onc.bhp@0.2.0 | example-ace-example-1 - FHIR R4

## Example QuestionnaireResponse: ace-example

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
ace-example-1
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
https://www.acesaware.org/wp-content/uploads/2022/07/ACE-Questionnaire-for-Adults-Identified-English-rev.7.26.22.pdf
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
/82814-5
"
,

"
text
"
: 
"
Emotional abuse--before 18 years old [ACE]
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
LA33-6
"
,

"
display
"
: 
"
Yes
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
/82815-2
"
,

"
text
"
: 
"
Physical abuse--before 18 years old [ACE]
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
LA33-6
"
,

"
display
"
: 
"
Yes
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
/82816-0
"
,

"
text
"
: 
"
Sexual abuse--before 18 years old [ACE]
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
LA33-6
"
,

"
display
"
: 
"
Yes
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
/82817-8
"
,

"
text
"
: 
"
Emotional neglect--before 18 years old [ACE]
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
LA33-6
"
,

"
display
"
: 
"
Yes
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
/82818-6
"
,

"
text
"
: 
"
Physical neglect--before 18 years old [ACE]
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
LA33-6
"
,

"
display
"
: 
"
Yes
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
/82820-2
"
,

"
text
"
: 
"
Domestic violence--before 18 years old [ACE]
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
/82822-8
"
,

"
text
"
: 
"
Mental illness in household--before 18 years old [ACE]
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
/82823-6
"
,

"
text
"
: 
"
Criminal household member--before 18 years old [ACE]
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
ace-example-1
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
https://www.acesaware.org/wp-content/uploads/2022/07/ACE-Questionnaire-for-Adults-Identified-English-rev.7.26.22.pdf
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
/82814-5
"
 />

<
text
value
=
"
Emotional abuse--before 18 years old [ACE]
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
LA33-6
"
 />

<
display
value
=
"
Yes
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
/82815-2
"
 />

<
text
value
=
"
Physical abuse--before 18 years old [ACE]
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
LA33-6
"
 />

<
display
value
=
"
Yes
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
/82816-0
"
 />

<
text
value
=
"
Sexual abuse--before 18 years old [ACE]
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
LA33-6
"
 />

<
display
value
=
"
Yes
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
/82817-8
"
 />

<
text
value
=
"
Emotional neglect--before 18 years old [ACE]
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
LA33-6
"
 />

<
display
value
=
"
Yes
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
/82818-6
"
 />

<
text
value
=
"
Physical neglect--before 18 years old [ACE]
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
LA33-6
"
 />

<
display
value
=
"
Yes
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
/82820-2
"
 />

<
text
value
=
"
Domestic violence--before 18 years old [ACE]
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
/82822-8
"
 />

<
text
value
=
"
Mental illness in household--before 18 years old [ACE]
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
/82823-6
"
 />

<
text
value
=
"
Criminal household member--before 18 years old [ACE]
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

</
QuestionnaireResponse
>


| | |
| :--- | :--- |
| QuestionnaireResponse.id[0] | ace-example-1 |
| QuestionnaireResponse.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0 |
| QuestionnaireResponse.questionnaire[0] | https://www.acesaware.org/wp-content/uploads/2022/07/ACE-Questionnaire-for-Adults-Identified-English-rev.7.26.22.pdf |
| QuestionnaireResponse.status[0] | completed |
| QuestionnaireResponse.subject[0].reference[0] | Patient/bh-patient-example |
| QuestionnaireResponse.subject[0].display[0] | James Wolff |
| QuestionnaireResponse.authored[0] | 2024-02-01T20:50:32.718Z |
| QuestionnaireResponse.author[0].reference[0] | Practitioner/ed-physician-example-1 |
| QuestionnaireResponse.item[0].linkId[0] | /82814-5 |
| QuestionnaireResponse.item[0].text[0] | Emotional abuse--before 18 years old [ACE] |
| QuestionnaireResponse.item[0].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[0].answer[0].value[0].code[0] | LA33-6 |
| QuestionnaireResponse.item[0].answer[0].value[0].display[0] | Yes |
| QuestionnaireResponse.item[1].linkId[0] | /82815-2 |
| QuestionnaireResponse.item[1].text[0] | Physical abuse--before 18 years old [ACE] |
| QuestionnaireResponse.item[1].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[1].answer[0].value[0].code[0] | LA33-6 |
| QuestionnaireResponse.item[1].answer[0].value[0].display[0] | Yes |
| QuestionnaireResponse.item[2].linkId[0] | /82816-0 |
| QuestionnaireResponse.item[2].text[0] | Sexual abuse--before 18 years old [ACE] |
| QuestionnaireResponse.item[2].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[2].answer[0].value[0].code[0] | LA33-6 |
| QuestionnaireResponse.item[2].answer[0].value[0].display[0] | Yes |
| QuestionnaireResponse.item[3].linkId[0] | /82817-8 |
| QuestionnaireResponse.item[3].text[0] | Emotional neglect--before 18 years old [ACE] |
| QuestionnaireResponse.item[3].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[3].answer[0].value[0].code[0] | LA33-6 |
| QuestionnaireResponse.item[3].answer[0].value[0].display[0] | Yes |
| QuestionnaireResponse.item[4].linkId[0] | /82818-6 |
| QuestionnaireResponse.item[4].text[0] | Physical neglect--before 18 years old [ACE] |
| QuestionnaireResponse.item[4].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[4].answer[0].value[0].code[0] | LA33-6 |
| QuestionnaireResponse.item[4].answer[0].value[0].display[0] | Yes |
| QuestionnaireResponse.item[5].linkId[0] | /82820-2 |
| QuestionnaireResponse.item[5].text[0] | Domestic violence--before 18 years old [ACE] |
| QuestionnaireResponse.item[5].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[5].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[5].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[6].linkId[0] | /82822-8 |
| QuestionnaireResponse.item[6].text[0] | Mental illness in household--before 18 years old [ACE] |
| QuestionnaireResponse.item[6].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[6].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[6].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[7].linkId[0] | /82823-6 |
| QuestionnaireResponse.item[7].text[0] | Criminal household member--before 18 years old [ACE] |
| QuestionnaireResponse.item[7].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[7].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[7].answer[0].value[0].display[0] | No |

