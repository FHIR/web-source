# Resource social-connection-example-1 (Goal)



## Resource Content

```json
{
  "resourceType" : "Goal",
  "id" : "social-connection-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/sdoh-clinicalcare/StructureDefinition/SDOHCC-Goal"]
  },
  "lifecycleStatus" : "active",
  "achievementStatus" : {
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/goal-achievement",
      "code" : "improving",
      "display" : "Improving"
    }]
  },
  "description" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "1230393005",
      "display" : "Adequate social participation (finding)"
    }]
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "statusDate" : "2024-02-01"
}

```
