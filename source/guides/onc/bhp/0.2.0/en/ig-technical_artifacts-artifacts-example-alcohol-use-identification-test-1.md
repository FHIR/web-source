# package:fhir.onc.bhp@0.2.0 | example-alcohol-use-identification-test-1 - FHIR R4

## Example QuestionnaireResponse: alcohol-use-identification-test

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
alcohol-use-identification-test-1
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
http://hl7.org/fhir/us/core/Questionnaire/AUDIT-C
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
/68517-2
"
,

"
text
"
: 
"
How many times in the past year have you have X or more drinks in a day?
"
,

"
answer
"
: 
[

{

"
valueDecimal
"
: 
3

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
/68519-8
"
,

"
text
"
: 
"
How many standard drinks containing alcohol do you have on a typical day?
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
LA15695-2
"
,

"
display
"
: 
"
3 or 4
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
/68520-6
"
,

"
text
"
: 
"
How often do you have 6 or more drinks on 1 occasion?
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
LA18876-5
"
,

"
display
"
: 
"
Monthly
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
/75626-2
"
,

"
text
"
: 
"
Total score [AUDIT-C]
"
,

"
answer
"
: 
[

{

"
valueDecimal
"
: 
3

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
alcohol-use-identification-test-1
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
http://hl7.org/fhir/us/core/Questionnaire/AUDIT-C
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
/68517-2
"
 />

<
text
value
=
"
How many times in the past year have you have X or more drinks in a day?
"
 />

<
answer
>

<
valueDecimal
value
=
"
3
"
 />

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
/68519-8
"
 />

<
text
value
=
"
How many standard drinks containing alcohol do you have on a typical day?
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
LA15695-2
"
 />

<
display
value
=
"
3 or 4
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
/68520-6
"
 />

<
text
value
=
"
How often do you have 6 or more drinks on 1 occasion?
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
LA18876-5
"
 />

<
display
value
=
"
Monthly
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
/75626-2
"
 />

<
text
value
=
"
Total score [AUDIT-C]
"
 />

<
answer
>

<
valueDecimal
value
=
"
3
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
| QuestionnaireResponse.id[0] | alcohol-use-identification-test-1 |
| QuestionnaireResponse.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0 |
| QuestionnaireResponse.questionnaire[0] | http://hl7.org/fhir/us/core/Questionnaire/AUDIT-C |
| QuestionnaireResponse.status[0] | completed |
| QuestionnaireResponse.subject[0].reference[0] | Patient/bh-patient-example |
| QuestionnaireResponse.subject[0].display[0] | James Wolff |
| QuestionnaireResponse.authored[0] | 2024-02-01T20:50:32.718Z |
| QuestionnaireResponse.author[0].reference[0] | Practitioner/ed-physician-example-1 |
| QuestionnaireResponse.item[0].linkId[0] | /68517-2 |
| QuestionnaireResponse.item[0].text[0] | How many times in the past year have you have X or more drinks in a day? |
| QuestionnaireResponse.item[0].answer[0].value[0] | 3 |
| QuestionnaireResponse.item[1].linkId[0] | /68519-8 |
| QuestionnaireResponse.item[1].text[0] | How many standard drinks containing alcohol do you have on a typical day? |
| QuestionnaireResponse.item[1].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[1].answer[0].value[0].code[0] | LA15695-2 |
| QuestionnaireResponse.item[1].answer[0].value[0].display[0] | 3 or 4 |
| QuestionnaireResponse.item[2].linkId[0] | /68520-6 |
| QuestionnaireResponse.item[2].text[0] | How often do you have 6 or more drinks on 1 occasion? |
| QuestionnaireResponse.item[2].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[2].answer[0].value[0].code[0] | LA18876-5 |
| QuestionnaireResponse.item[2].answer[0].value[0].display[0] | Monthly |
| QuestionnaireResponse.item[3].linkId[0] | /75626-2 |
| QuestionnaireResponse.item[3].text[0] | Total score [AUDIT-C] |
| QuestionnaireResponse.item[3].answer[0].value[0] | 3 |

