# package:fhir.onc.bhp@0.2.0 | example-phq-9-example-1 - FHIR R4

## Example QuestionnaireResponse: phq-9-example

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
phq-9-example-1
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
http://hl7.org/fhir/us/core/Questionnaire/phq-9-example|6.1.0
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
/44250-9
"
,

"
text
"
: 
"
Little interest or pleasure in doing things?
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
LA6570-1
"
,

"
display
"
: 
"
More than half the days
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
/44255-8
"
,

"
text
"
: 
"
Feeling down, depressed, or hopeless?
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
LA6570-1
"
,

"
display
"
: 
"
More than half the days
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
/44259-0
"
,

"
text
"
: 
"
Trouble falling or staying asleep, or sleeping too much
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
LA6570-1
"
,

"
display
"
: 
"
More than half the days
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
/44254-1
"
,

"
text
"
: 
"
Feeling tired or having little energy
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
LA6570-1
"
,

"
display
"
: 
"
More than half the days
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
/44251-7
"
,

"
text
"
: 
"
Poor appetite or overeating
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
LA6569-3
"
,

"
display
"
: 
"
Several days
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
/44258-2
"
,

"
text
"
: 
"
Feeling bad about yourself-or that you are a failure or have let yourself or your family down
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
LA6569-3
"
,

"
display
"
: 
"
Several days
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
/44252-5
"
,

"
text
"
: 
"
Trouble concentrating on things, such as reading the newspaper or watching television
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
LA6570-1
"
,

"
display
"
: 
"
More than half the days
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
/44253-3
"
,

"
text
"
: 
"
Moving or speaking so slowly that other people could have noticed. Or the opposite-being so fidgety or restless that you have been moving around a lot more than usual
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
LA6568-5
"
,

"
display
"
: 
"
Not at all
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
/44260-8
"
,

"
text
"
: 
"
Thoughts that you would be better off dead, or of hurting yourself in some way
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
LA6568-5
"
,

"
display
"
: 
"
Not at all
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
/44261-6
"
,

"
text
"
: 
"
Patient health questionnaire 9 item total score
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
12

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
/69722-7
"
,

"
text
"
: 
"
How difficult have these problems made it for you to do your work, take care of things at home, or get along with other people?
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
LA6573-5
"
,

"
display
"
: 
"
Somewhat difficult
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
phq-9-example-1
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
http://hl7.org/fhir/us/core/Questionnaire/phq-9-example|6.1.0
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
/44250-9
"
 />

<
text
value
=
"
Little interest or pleasure in doing things?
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
LA6570-1
"
 />

<
display
value
=
"
More than half the days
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
/44255-8
"
 />

<
text
value
=
"
Feeling down, depressed, or hopeless?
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
LA6570-1
"
 />

<
display
value
=
"
More than half the days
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
/44259-0
"
 />

<
text
value
=
"
Trouble falling or staying asleep, or sleeping too much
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
LA6570-1
"
 />

<
display
value
=
"
More than half the days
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
/44254-1
"
 />

<
text
value
=
"
Feeling tired or having little energy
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
LA6570-1
"
 />

<
display
value
=
"
More than half the days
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
/44251-7
"
 />

<
text
value
=
"
Poor appetite or overeating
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
LA6569-3
"
 />

<
display
value
=
"
Several days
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
/44258-2
"
 />

<
text
value
=
"
Feeling bad about yourself-or that you are a failure or have let yourself or your family down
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
LA6569-3
"
 />

<
display
value
=
"
Several days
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
/44252-5
"
 />

<
text
value
=
"
Trouble concentrating on things, such as reading the newspaper or watching television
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
LA6570-1
"
 />

<
display
value
=
"
More than half the days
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
/44253-3
"
 />

<
text
value
=
"
Moving or speaking so slowly that other people could have noticed. Or the opposite-being so fidgety or restless that you have been moving around a lot more than usual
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
LA6568-5
"
 />

<
display
value
=
"
Not at all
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
/44260-8
"
 />

<
text
value
=
"
Thoughts that you would be better off dead, or of hurting yourself in some way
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
LA6568-5
"
 />

<
display
value
=
"
Not at all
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
/44261-6
"
 />

<
text
value
=
"
Patient health questionnaire 9 item total score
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
12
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
/69722-7
"
 />

<
text
value
=
"
How difficult have these problems made it for you to do your work, take care of things at home, or get along with other people?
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
LA6573-5
"
 />

<
display
value
=
"
Somewhat difficult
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
| QuestionnaireResponse.id[0] | phq-9-example-1 |
| QuestionnaireResponse.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-questionnaireresponse|6.1.0 |
| QuestionnaireResponse.questionnaire[0] | http://hl7.org/fhir/us/core/Questionnaire/phq-9-example|6.1.0 |
| QuestionnaireResponse.status[0] | completed |
| QuestionnaireResponse.subject[0].reference[0] | Patient/bh-patient-example |
| QuestionnaireResponse.subject[0].display[0] | James Wolff |
| QuestionnaireResponse.authored[0] | 2024-02-01T20:50:32.718Z |
| QuestionnaireResponse.author[0].reference[0] | Practitioner/ed-physician-example-1 |
| QuestionnaireResponse.item[0].linkId[0] | /44250-9 |
| QuestionnaireResponse.item[0].text[0] | Little interest or pleasure in doing things? |
| QuestionnaireResponse.item[0].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[0].answer[0].value[0].code[0] | LA6570-1 |
| QuestionnaireResponse.item[0].answer[0].value[0].display[0] | More than half the days |
| QuestionnaireResponse.item[1].linkId[0] | /44255-8 |
| QuestionnaireResponse.item[1].text[0] | Feeling down, depressed, or hopeless? |
| QuestionnaireResponse.item[1].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[1].answer[0].value[0].code[0] | LA6570-1 |
| QuestionnaireResponse.item[1].answer[0].value[0].display[0] | More than half the days |
| QuestionnaireResponse.item[2].linkId[0] | /44259-0 |
| QuestionnaireResponse.item[2].text[0] | Trouble falling or staying asleep, or sleeping too much |
| QuestionnaireResponse.item[2].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[2].answer[0].value[0].code[0] | LA6570-1 |
| QuestionnaireResponse.item[2].answer[0].value[0].display[0] | More than half the days |
| QuestionnaireResponse.item[3].linkId[0] | /44254-1 |
| QuestionnaireResponse.item[3].text[0] | Feeling tired or having little energy |
| QuestionnaireResponse.item[3].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[3].answer[0].value[0].code[0] | LA6570-1 |
| QuestionnaireResponse.item[3].answer[0].value[0].display[0] | More than half the days |
| QuestionnaireResponse.item[4].linkId[0] | /44251-7 |
| QuestionnaireResponse.item[4].text[0] | Poor appetite or overeating |
| QuestionnaireResponse.item[4].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[4].answer[0].value[0].code[0] | LA6569-3 |
| QuestionnaireResponse.item[4].answer[0].value[0].display[0] | Several days |
| QuestionnaireResponse.item[5].linkId[0] | /44258-2 |
| QuestionnaireResponse.item[5].text[0] | Feeling bad about yourself-or that you are a failure or have let yourself or your family down |
| QuestionnaireResponse.item[5].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[5].answer[0].value[0].code[0] | LA6569-3 |
| QuestionnaireResponse.item[5].answer[0].value[0].display[0] | Several days |
| QuestionnaireResponse.item[6].linkId[0] | /44252-5 |
| QuestionnaireResponse.item[6].text[0] | Trouble concentrating on things, such as reading the newspaper or watching television |
| QuestionnaireResponse.item[6].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[6].answer[0].value[0].code[0] | LA6570-1 |
| QuestionnaireResponse.item[6].answer[0].value[0].display[0] | More than half the days |
| QuestionnaireResponse.item[7].linkId[0] | /44253-3 |
| QuestionnaireResponse.item[7].text[0] | Moving or speaking so slowly that other people could have noticed. Or the opposite-being so fidgety or restless that you have been moving around a lot more than usual |
| QuestionnaireResponse.item[7].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[7].answer[0].value[0].code[0] | LA6568-5 |
| QuestionnaireResponse.item[7].answer[0].value[0].display[0] | Not at all |
| QuestionnaireResponse.item[8].linkId[0] | /44260-8 |
| QuestionnaireResponse.item[8].text[0] | Thoughts that you would be better off dead, or of hurting yourself in some way |
| QuestionnaireResponse.item[8].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[8].answer[0].value[0].code[0] | LA6568-5 |
| QuestionnaireResponse.item[8].answer[0].value[0].display[0] | Not at all |
| QuestionnaireResponse.item[9].linkId[0] | /44261-6 |
| QuestionnaireResponse.item[9].text[0] | Patient health questionnaire 9 item total score |
| QuestionnaireResponse.item[9].answer[0].value[0] | 12 |
| QuestionnaireResponse.item[10].linkId[0] | /69722-7 |
| QuestionnaireResponse.item[10].text[0] | How difficult have these problems made it for you to do your work, take care of things at home, or get along with other people? |
| QuestionnaireResponse.item[10].answer[0].value[0].system[0] | http://loinc.org |
| QuestionnaireResponse.item[10].answer[0].value[0].code[0] | LA6573-5 |
| QuestionnaireResponse.item[10].answer[0].value[0].display[0] | Somewhat difficult |

