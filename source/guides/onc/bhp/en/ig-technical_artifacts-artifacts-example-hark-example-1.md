# package:fhir.onc.bhp@0.2.0 | example-hark-example-1 - FHIR R4

## Example QuestionnaireResponse: hark-example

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
hark-example-1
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
https://www.etsu.edu/institute/child-family-health/documents/mahf_dv_hark_c.pdf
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
/76499-3
"
,

"
text
"
: 
"
Within the last year, have you been humiliated or emotionally abused in other ways by your partner or ex-partner?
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
/76501-6
"
,

"
text
"
: 
"
Within the last year, have you been afraid of your partner or ex-partner?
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
/76502-4
"
,

"
text
"
: 
"
Within the last year, have you been raped or forced to have any kind of sexual activity by your partner or ex-partner?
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
/76503-2
"
,

"
text
"
: 
"
Within the last year, have you been kicked, hit, slapped, or otherwise physically hurt by your partner or ex-partner?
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
/76504-0
"
,

"
text
"
: 
"
Total score [HARK]
"
,

"
answer
"
: 
[

{

"
valueInteger
"
: 
0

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
hark-example-1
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
https://www.etsu.edu/institute/child-family-health/documents/mahf_dv_hark_c.pdf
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
/76499-3
"
 />

<
text
value
=
"
Within the last year, have you been humiliated or emotionally abused in other ways by your partner or ex-partner?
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
/76501-6
"
 />

<
text
value
=
"
Within the last year, have you been afraid of your partner or ex-partner?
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
/76502-4
"
 />

<
text
value
=
"
Within the last year, have you been raped or forced to have any kind of sexual activity by your partner or ex-partner?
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
/76503-2
"
 />

<
text
value
=
"
Within the last year, have you been kicked, hit, slapped, or otherwise physically hurt by your partner or ex-partner?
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
/76504-0
"
 />

<
text
value
=
"
Total score [HARK]
"
 />

<
answer
>

<
valueInteger
value
=
"
0
"
 />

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
| QuestionnaireResponse.id[0] | hark-example-1 |
| QuestionnaireResponse.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0 |
| QuestionnaireResponse.questionnaire[0] | https://www.etsu.edu/institute/child-family-health/documents/mahf_dv_hark_c.pdf |
| QuestionnaireResponse.status[0] | completed |
| QuestionnaireResponse.subject[0].reference[0] | Patient/bh-patient-example |
| QuestionnaireResponse.subject[0].display[0] | James Wolff |
| QuestionnaireResponse.authored[0] | 2024-02-01T20:50:32.718Z |
| QuestionnaireResponse.author[0].reference[0] | Practitioner/ed-physician-example-1 |
| QuestionnaireResponse.item[0].linkId[0] | /76499-3 |
| QuestionnaireResponse.item[0].text[0] | Within the last year, have you been humiliated or emotionally abused in other ways by your partner or ex-partner? |
| QuestionnaireResponse.item[0].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[0].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[0].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[1].linkId[0] | /76501-6 |
| QuestionnaireResponse.item[1].text[0] | Within the last year, have you been afraid of your partner or ex-partner? |
| QuestionnaireResponse.item[1].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[1].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[1].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[2].linkId[0] | /76502-4 |
| QuestionnaireResponse.item[2].text[0] | Within the last year, have you been raped or forced to have any kind of sexual activity by your partner or ex-partner? |
| QuestionnaireResponse.item[2].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[2].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[2].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[3].linkId[0] | /76503-2 |
| QuestionnaireResponse.item[3].text[0] | Within the last year, have you been kicked, hit, slapped, or otherwise physically hurt by your partner or ex-partner? |
| QuestionnaireResponse.item[3].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[3].answer[0].value[0].code[0] | LA32-8 |
| QuestionnaireResponse.item[3].answer[0].value[0].display[0] | No |
| QuestionnaireResponse.item[4].linkId[0] | /76504-0 |
| QuestionnaireResponse.item[4].text[0] | Total score [HARK] |
| QuestionnaireResponse.item[4].answer[0].value[0] | 0 |

