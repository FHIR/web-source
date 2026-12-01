# Resource food-insecurity-example-1 (Goal)



## Resource Content

```json
{
  "resourceType" : "Goal",
  "id" : "food-insecurity-example-1",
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
  "category" : [{
    "coding" : [{
      "system" : "http://hl7.org/fhir/us/sdoh-clinicalcare/CodeSystem/SDOHCC-CodeSystemTemporaryCodes",
      "code" : "food-insecurity",
      "display" : "Food Insecurity"
    }]
  }],
  "description" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "1078229009",
      "display" : "Food security"
    }]
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "target" : [{
    "measure" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "88124-3",
        "display" : "Food insecurity risk [HVS]"
      }]
    },
    "detailCodeableConcept" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "LA19983-8",
        "display" : "No risk"
      }]
    },
    "dueDate" : "2025-12-10"
  }],
  "statusDate" : "2024-02-01"
}

```
